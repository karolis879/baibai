<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\WalletTransactionReason;
use App\Exceptions\InsufficientFundsException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Listing;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use App\Services\Payments\PaymentSimulator;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

/**
 * Owns the whole escrow order lifecycle. Every public method here is one
 * named, legal transition; each asserts the order's current status (and,
 * where relevant, which user is acting) before mutating anything, runs
 * inside a DB transaction with a row lock on the order/listing, and appends
 * an OrderStatusHistory row. Money only ever moves in release() (escrow ->
 * seller wallet, minus commission) and refund() (escrow -> buyer wallet) —
 * no other method here, and no controller anywhere, touches a wallet
 * balance directly.
 */
class OrderService
{
    public function __construct(
        private readonly WalletService $wallets,
        private readonly PaymentSimulator $paymentSimulator,
    ) {}

    /**
     * Reserve a listing for a buyer at a given price (the listing's current
     * price for a normal checkout, or the winning bid for an auction win),
     * creating a pending_payment order. The listing is locked and flipped to
     * pending_payment in the same transaction, so a second concurrent
     * checkout attempt on the same listing fails instead of racing.
     */
    public function reserve(Listing $listing, User $buyer, ?int $amountCentsOverride = null, ?int $paymentDueMinutes = null): Order
    {
        return DB::transaction(function () use ($listing, $buyer, $amountCentsOverride, $paymentDueMinutes) {
            /** @var Listing $listing */
            $listing = Listing::query()->whereKey($listing->id)->lockForUpdate()->firstOrFail();

            if ($listing->status !== ListingStatus::Active) {
                throw new InvalidOrderTransitionException('Šis skelbimas šiuo metu neparduodamas (jau parduotas arba rezervuotas).');
            }

            if ($listing->user_id === $buyer->id) {
                throw new InvalidOrderTransitionException('Negalite pirkti savo paties skelbimo.');
            }

            $amountCents = $amountCentsOverride ?? Money::toCents((string) $listing->price);
            $dueMinutes = $paymentDueMinutes ?? (int) config('marketplace.reservation_minutes');

            $order = new Order;
            $order->forceFill([
                'listing_id' => $listing->id,
                'buyer_id' => $buyer->id,
                'seller_id' => $listing->user_id,
                'status' => OrderStatus::PendingPayment,
                'amount_cents' => $amountCents,
                'payment_due_at' => now()->addMinutes($dueMinutes),
            ]);
            $order->save();

            $listing->status = ListingStatus::PendingPayment;
            $listing->save();

            $this->recordHistory($order, null, OrderStatus::PendingPayment, $buyer, 'rezervuota');

            return $order;
        });
    }

    /**
     * Capture payment for a pending_payment order (wallet balance or a
     * simulated card charge) and move it into escrow (status: paid).
     *
     * @throws InsufficientFundsException if paying from wallet with too little balance
     * @throws \RuntimeException if the simulated card charge is declined
     */
    public function pay(
        Order $order,
        User $actor,
        PaymentMethod $method,
        array $shipping,
        ?string $cardNumber = null,
        ?string $cardExpiry = null,
        ?string $cardCvv = null,
    ): Order {
        return DB::transaction(function () use ($order, $actor, $method, $shipping, $cardNumber, $cardExpiry, $cardCvv) {
            /** @var Order $order */
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== OrderStatus::PendingPayment) {
                throw new InvalidOrderTransitionException('Šis užsakymas jau apmokėtas arba nebegalioja.');
            }

            if ($order->buyer_id !== $actor->id) {
                throw new InvalidOrderTransitionException('Tik pirkėjas gali apmokėti šį užsakymą.');
            }

            if ($order->payment_due_at !== null && now()->greaterThan($order->payment_due_at)) {
                throw new InvalidOrderTransitionException('Apmokėjimo laikas šiam užsakymui baigėsi.');
            }

            $note = 'wallet';

            if ($method === PaymentMethod::Wallet) {
                $this->wallets->debit($actor, $order->amount_cents, WalletTransactionReason::OrderPayment, $order);
            } else {
                $result = $this->paymentSimulator->charge(
                    (string) $cardNumber,
                    (string) $cardExpiry,
                    (string) $cardCvv,
                    $order->amount_cents,
                );

                if (! $result->success) {
                    throw new InvalidOrderTransitionException(match ($result->declineReason) {
                        'invalid_number' => 'Kortelės numeris neteisingas.',
                        'insufficient_funds' => 'Kortelė atmesta: nepakanka lėšų.',
                        default => 'Kortelė atmesta banko.',
                    });
                }

                $note = "card **** {$result->last4}";
            }

            $commissionRate = (float) config('marketplace.commission_rate');
            $feeCents = (int) round($order->amount_cents * $commissionRate);

            $order->forceFill([
                'status' => OrderStatus::Paid,
                'payment_method' => $method,
                'paid_at' => now(),
                'fee_cents' => $feeCents,
                'seller_net_cents' => $order->amount_cents - $feeCents,
                'shipping_name' => $shipping['name'],
                'shipping_address' => $shipping['address'],
                'shipping_city' => $shipping['city'],
                'shipping_postal_code' => $shipping['postal_code'],
                'shipping_phone' => $shipping['phone'] ?? null,
            ]);
            $order->save();

            $listing = Listing::query()->whereKey($order->listing_id)->lockForUpdate()->firstOrFail();
            $listing->status = ListingStatus::Sold;
            $listing->save();

            $this->recordHistory($order, OrderStatus::PendingPayment, OrderStatus::Paid, $actor, $note);

            return $order;
        });
    }

    public function ship(Order $order, User $actor, string $trackingNumber): Order
    {
        return DB::transaction(function () use ($order, $actor, $trackingNumber) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== OrderStatus::Paid) {
                throw new InvalidOrderTransitionException('Užsakymas turi būti apmokėtas prieš siunčiant.');
            }

            if ($order->seller_id !== $actor->id) {
                throw new InvalidOrderTransitionException('Tik pardavėjas gali pažymėti siuntą kaip išsiųstą.');
            }

            $order->forceFill([
                'status' => OrderStatus::Shipped,
                'shipped_at' => now(),
                'tracking_number' => $trackingNumber,
            ]);
            $order->save();

            $this->recordHistory($order, OrderStatus::Paid, OrderStatus::Shipped, $actor, "sekimo nr.: {$trackingNumber}");

            return $order;
        });
    }

    public function confirmDelivery(Order $order, ?User $actor): Order
    {
        return DB::transaction(function () use ($order, $actor) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== OrderStatus::Shipped) {
                throw new InvalidOrderTransitionException('Užsakymas dar nepažymėtas kaip išsiųstas.');
            }

            if ($actor !== null && $order->buyer_id !== $actor->id) {
                throw new InvalidOrderTransitionException('Tik pirkėjas gali patvirtinti gavimą.');
            }

            $windowDays = (int) config('marketplace.return_window_days');

            $order->forceFill([
                'status' => OrderStatus::Delivered,
                'delivered_at' => now(),
                'return_window_ends_at' => now()->addDays($windowDays),
            ]);
            $order->save();

            $note = $actor !== null ? 'pirkėjas patvirtino gavimą' : 'automatiškai patvirtinta (pirkėjas nesureagavo)';
            $this->recordHistory($order, OrderStatus::Shipped, OrderStatus::Delivered, $actor, $note);

            return $order;
        });
    }

    public function requestReturn(Order $order, User $actor, string $reason): Order
    {
        return DB::transaction(function () use ($order, $actor, $reason) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== OrderStatus::Delivered) {
                throw new InvalidOrderTransitionException('Grąžinimą galima prašyti tik pristatytai prekei.');
            }

            if ($order->buyer_id !== $actor->id) {
                throw new InvalidOrderTransitionException('Tik pirkėjas gali prašyti grąžinimo.');
            }

            if ($order->return_window_ends_at !== null && now()->greaterThan($order->return_window_ends_at)) {
                throw new InvalidOrderTransitionException('Grąžinimo laikotarpis šiam užsakymui jau baigėsi.');
            }

            $order->forceFill([
                'status' => OrderStatus::ReturnRequested,
                'return_requested_at' => now(),
                'return_reason' => $reason,
            ]);
            $order->save();

            $this->recordHistory($order, OrderStatus::Delivered, OrderStatus::ReturnRequested, $actor, $reason);

            return $order;
        });
    }

    public function approveReturn(Order $order, User $actor): Order
    {
        $order = Order::query()->whereKey($order->id)->firstOrFail();

        if ($order->status !== OrderStatus::ReturnRequested) {
            throw new InvalidOrderTransitionException('Šiam užsakymui grąžinimas neprašomas.');
        }

        if ($order->seller_id !== $actor->id) {
            throw new InvalidOrderTransitionException('Tik pardavėjas gali patvirtinti grąžinimą.');
        }

        return $this->refund($order, $actor, 'pardavėjas patvirtino grąžinimą');
    }

    public function rejectReturn(Order $order, User $actor): Order
    {
        return DB::transaction(function () use ($order, $actor) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($order->status !== OrderStatus::ReturnRequested) {
                throw new InvalidOrderTransitionException('Šiam užsakymui grąžinimas neprašomas.');
            }

            if ($order->seller_id !== $actor->id) {
                throw new InvalidOrderTransitionException('Tik pardavėjas gali atmesti grąžinimą.');
            }

            $order->forceFill([
                'status' => OrderStatus::Disputed,
                'disputed_at' => now(),
            ]);
            $order->save();

            $this->recordHistory($order, OrderStatus::ReturnRequested, OrderStatus::Disputed, $actor, 'pardavėjas atmetė grąžinimą, ginčas perduotas administracijai');

            return $order;
        });
    }

    public function resolveDispute(Order $order, User $admin, string $resolution): Order
    {
        if (! $admin->is_admin) {
            throw new InvalidOrderTransitionException('Tik administratorius gali spręsti ginčus.');
        }

        $order = Order::query()->whereKey($order->id)->firstOrFail();

        if ($order->status !== OrderStatus::Disputed) {
            throw new InvalidOrderTransitionException('Šis užsakymas neturi aktyvaus ginčo.');
        }

        return $resolution === 'release'
            ? $this->release($order, $admin, 'administratorius išsprendė ginčą: lėšos pardavėjui')
            : $this->refund($order, $admin, 'administratorius išsprendė ginčą: lėšos grąžintos pirkėjui');
    }

    /**
     * Release escrowed funds to the seller's wallet (minus the platform
     * commission already computed at pay() time). Reachable from Delivered
     * (normal path, auto-fired by the auto-release command once the return
     * window has passed) or Disputed (admin resolution).
     */
    public function release(Order $order, ?User $actor, string $note): Order
    {
        return DB::transaction(function () use ($order, $actor, $note) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($order->status, [OrderStatus::Delivered, OrderStatus::Disputed], true)) {
                throw new InvalidOrderTransitionException('Šio užsakymo būsena neleidžia išmokėti lėšų.');
            }

            $seller = User::query()->findOrFail($order->seller_id);
            $this->wallets->credit($seller, $order->seller_net_cents, WalletTransactionReason::OrderRelease, $order);

            $from = $order->status;
            $order->forceFill([
                'status' => OrderStatus::Completed,
                'completed_at' => now(),
            ]);
            $order->save();

            $this->recordHistory($order, $from, OrderStatus::Completed, $actor, $note);

            return $order;
        });
    }

    /**
     * Refund escrowed funds to the buyer's wallet. Reachable from
     * ReturnRequested (seller-approved return), Disputed (admin resolution),
     * or Paid (pre-shipping cancellation refunding a captured payment).
     */
    public function refund(Order $order, ?User $actor, string $note): Order
    {
        return DB::transaction(function () use ($order, $actor, $note) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($order->status, [OrderStatus::ReturnRequested, OrderStatus::Disputed, OrderStatus::Paid], true)) {
                throw new InvalidOrderTransitionException('Šio užsakymo būsena neleidžia grąžinti lėšų.');
            }

            $buyer = User::query()->findOrFail($order->buyer_id);
            $this->wallets->credit($buyer, $order->amount_cents, WalletTransactionReason::OrderRefund, $order);

            $from = $order->status;
            $order->forceFill([
                'status' => OrderStatus::Refunded,
                'refunded_at' => now(),
            ]);
            $order->save();

            $this->recordHistory($order, $from, OrderStatus::Refunded, $actor, $note);

            return $order;
        });
    }

    /**
     * Cancel an unpaid or not-yet-shipped order. If it had already been
     * paid, the captured amount is refunded to the buyer's wallet. The
     * listing is freed back to `active` for resale — except an auction win
     * that goes unpaid, which ends the auction unsold rather than reopening
     * bidding.
     */
    public function cancel(Order $order, ?User $actor, string $note): Order
    {
        return DB::transaction(function () use ($order, $actor, $note) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($order->status, [OrderStatus::PendingPayment, OrderStatus::Paid], true)) {
                throw new InvalidOrderTransitionException('Šio užsakymo jau negalima atšaukti.');
            }

            $from = $order->status;
            $wasPaid = $from === OrderStatus::Paid;

            if ($wasPaid) {
                $buyer = User::query()->findOrFail($order->buyer_id);
                $this->wallets->credit($buyer, $order->amount_cents, WalletTransactionReason::OrderRefund, $order);
            }

            $order->forceFill([
                'status' => OrderStatus::Cancelled,
                'cancelled_at' => now(),
            ]);
            $order->save();

            $listing = Listing::query()->whereKey($order->listing_id)->lockForUpdate()->first();

            if ($listing !== null) {
                $listing->status = ($listing->isAuction() && $listing->winner_id === $order->buyer_id)
                    ? ListingStatus::EndedNoSale
                    : ListingStatus::Active;
                $listing->save();
            }

            $this->recordHistory($order, $from, OrderStatus::Cancelled, $actor, $note);

            return $order;
        });
    }

    /** Scheduled-command entry point: auto-confirm deliveries the buyer never confirmed. */
    public function autoConfirmDeliveries(): int
    {
        $cutoff = now()->subDays((int) config('marketplace.auto_confirm_days'));
        $count = 0;

        Order::query()
            ->where('status', OrderStatus::Shipped->value)
            ->where('shipped_at', '<=', $cutoff)
            ->each(function (Order $order) use (&$count) {
                $this->confirmDelivery($order, null);
                $count++;
            });

        return $count;
    }

    /** Scheduled-command entry point: auto-release escrow once the return window has passed. */
    public function autoReleaseExpired(): int
    {
        $count = 0;

        Order::query()
            ->where('status', OrderStatus::Delivered->value)
            ->where('return_window_ends_at', '<=', now())
            ->each(function (Order $order) use (&$count) {
                $this->release($order, null, 'automatinis lėšų išmokėjimas (grąžinimo laikotarpis baigėsi)');
                $count++;
            });

        return $count;
    }

    /** Scheduled-command entry point: cancel reservations/auction wins that were never paid in time. */
    public function expireUnpaid(): int
    {
        $count = 0;

        Order::query()
            ->where('status', OrderStatus::PendingPayment->value)
            ->where('payment_due_at', '<=', now())
            ->each(function (Order $order) use (&$count) {
                $this->cancel($order, null, 'apmokėjimo laikas baigėsi');
                $count++;
            });

        return $count;
    }

    private function recordHistory(Order $order, ?OrderStatus $from, OrderStatus $to, ?User $actor, ?string $note): void
    {
        $history = new OrderStatusHistory;
        $history->forceFill([
            'order_id' => $order->id,
            'from_status' => $from,
            'to_status' => $to,
            'actor_id' => $actor?->id,
            'note' => $note,
        ]);
        $history->save();
    }
}
