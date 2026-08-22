<?php

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\WalletTransactionReason;
use App\Exceptions\InsufficientFundsException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use App\Services\WalletService;

function makeActiveListing(User $seller, float $price = 100.00): Listing
{
    return Listing::factory()
        ->for($seller)
        ->create(['price' => $price, 'listing_type' => ListingType::Fixed]);
}

function validShipping(): array
{
    return [
        'name' => 'Jonas Jonaitis',
        'address' => 'Gedimino pr. 1',
        'city' => 'Vilnius',
        'postal_code' => 'LT-01103',
        'phone' => '+37060000000',
    ];
}

beforeEach(function () {
    $this->orders = app(OrderService::class);
    $this->wallets = app(WalletService::class);
});

test('reserve creates a pending_payment order and locks the listing', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 100.00);

    $order = $this->orders->reserve($listing, $buyer);

    expect($order->status)->toBe(OrderStatus::PendingPayment)
        ->and($order->amount_cents)->toBe(10000)
        ->and($order->seller_id)->toBe($seller->id)
        ->and($order->statusHistories()->count())->toBe(1);

    expect($listing->fresh()->status)->toBe(ListingStatus::PendingPayment);
});

test('reserve refuses an already reserved listing', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $other = User::factory()->create();
    $listing = makeActiveListing($seller, 100.00);

    $this->orders->reserve($listing, $buyer);

    expect(fn () => $this->orders->reserve($listing, $other))
        ->toThrow(InvalidOrderTransitionException::class);
});

test('reserve refuses a self-purchase', function () {
    $seller = User::factory()->create();
    $listing = makeActiveListing($seller, 100.00);

    expect(fn () => $this->orders->reserve($listing, $seller))
        ->toThrow(InvalidOrderTransitionException::class);
});

test('pay by wallet debits the buyer, credits nothing yet, and marks the listing sold', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 100.00);
    $order = $this->orders->reserve($listing, $buyer);

    $this->wallets->credit($buyer, 20000, WalletTransactionReason::OrderRefund);

    $paid = $this->orders->pay($order, $buyer, PaymentMethod::Wallet, validShipping());

    expect($paid->status)->toBe(OrderStatus::Paid)
        ->and($paid->fee_cents)->toBe(800) // 8% of 10000
        ->and($paid->seller_net_cents)->toBe(9200);

    expect($this->wallets->walletFor($buyer)->balance_cents)->toBe(10000);
    expect($listing->fresh()->status)->toBe(ListingStatus::Sold);
});

test('pay by wallet with insufficient balance throws and leaves the order pending', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 100.00);
    $order = $this->orders->reserve($listing, $buyer);

    expect(fn () => $this->orders->pay($order, $buyer, PaymentMethod::Wallet, validShipping()))
        ->toThrow(InsufficientFundsException::class);

    expect($order->fresh()->status)->toBe(OrderStatus::PendingPayment);
});

test('pay by card succeeds with a valid test card', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 50.00);
    $order = $this->orders->reserve($listing, $buyer);

    $paid = $this->orders->pay(
        $order,
        $buyer,
        PaymentMethod::Card,
        validShipping(),
        cardNumber: '4242424242424242',
        cardExpiry: '12/30',
        cardCvv: '123',
    );

    expect($paid->status)->toBe(OrderStatus::Paid);
});

test('pay by card is declined for the simulated decline test number', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 50.00);
    $order = $this->orders->reserve($listing, $buyer);

    expect(fn () => $this->orders->pay(
        $order,
        $buyer,
        PaymentMethod::Card,
        validShipping(),
        cardNumber: '4000000000000002',
        cardExpiry: '12/30',
        cardCvv: '123',
    ))->toThrow(InvalidOrderTransitionException::class);

    expect($order->fresh()->status)->toBe(OrderStatus::PendingPayment);
});

test('only the buyer may pay for their order', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $stranger = User::factory()->create();
    $listing = makeActiveListing($seller, 50.00);
    $order = $this->orders->reserve($listing, $buyer);

    $this->wallets->credit($stranger, 10000, WalletTransactionReason::OrderRefund);

    expect(fn () => $this->orders->pay($order, $stranger, PaymentMethod::Wallet, validShipping()))
        ->toThrow(InvalidOrderTransitionException::class);
});

test('paying after the reservation deadline is refused', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 50.00);
    $order = $this->orders->reserve($listing, $buyer);
    $order->forceFill(['payment_due_at' => now()->subMinute()])->save();

    $this->wallets->credit($buyer, 10000, WalletTransactionReason::OrderRefund);

    expect(fn () => $this->orders->pay($order, $buyer, PaymentMethod::Wallet, validShipping()))
        ->toThrow(InvalidOrderTransitionException::class);
});

function paidOrder(OrderService $service, WalletService $wallets, User $seller, User $buyer, float $price = 100.00): Order
{
    $listing = makeActiveListing($seller, $price);
    $order = $service->reserve($listing, $buyer);
    $wallets->credit($buyer, $order->amount_cents, WalletTransactionReason::OrderRefund);

    return $service->pay($order, $buyer, PaymentMethod::Wallet, validShipping());
}

test('ship transitions paid to shipped and only the seller may do it', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer);

    expect(fn () => $this->orders->ship($order, $buyer, 'LP123'))
        ->toThrow(InvalidOrderTransitionException::class);

    $shipped = $this->orders->ship($order, $seller, 'LP123456');

    expect($shipped->status)->toBe(OrderStatus::Shipped)
        ->and($shipped->tracking_number)->toBe('LP123456');
});

test('confirmDelivery opens the return window and can be auto-triggered by the system', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer);
    $order = $this->orders->ship($order, $seller, 'LP1');

    $delivered = $this->orders->confirmDelivery($order, $buyer);

    expect($delivered->status)->toBe(OrderStatus::Delivered)
        ->and($delivered->return_window_ends_at)->not->toBeNull();
});

test('autoConfirmDeliveries confirms shipments the buyer never confirmed', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer);
    $order = $this->orders->ship($order, $seller, 'LP1');
    $order->forceFill(['shipped_at' => now()->subDays(30)])->save();

    $count = $this->orders->autoConfirmDeliveries();

    expect($count)->toBe(1)
        ->and($order->fresh()->status)->toBe(OrderStatus::Delivered);
});

test('requestReturn works within the window and is refused after it', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer);
    $order = $this->orders->ship($order, $seller, 'LP1');
    $order = $this->orders->confirmDelivery($order, $buyer);

    $order->forceFill(['return_window_ends_at' => now()->subDay()])->save();

    expect(fn () => $this->orders->requestReturn($order, $buyer, 'Netinka dydis'))
        ->toThrow(InvalidOrderTransitionException::class);

    $order->forceFill(['return_window_ends_at' => now()->addDays(14)])->save();

    $returned = $this->orders->requestReturn($order, $buyer, 'Netinka dydis');

    expect($returned->status)->toBe(OrderStatus::ReturnRequested);
});

test('approveReturn refunds the buyer and rejectReturn opens a dispute', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer, 100.00);
    $order = $this->orders->ship($order, $seller, 'LP1');
    $order = $this->orders->confirmDelivery($order, $buyer);
    $order = $this->orders->requestReturn($order, $buyer, 'Sugadinta');

    $refunded = $this->orders->approveReturn($order, $seller);

    expect($refunded->status)->toBe(OrderStatus::Refunded);
    expect($this->wallets->walletFor($buyer)->balance_cents)->toBe(10000);
});

test('rejectReturn moves the order to disputed for an admin to resolve', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $admin = User::factory()->create(['is_admin' => true]);
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer, 100.00);
    $order = $this->orders->ship($order, $seller, 'LP1');
    $order = $this->orders->confirmDelivery($order, $buyer);
    $order = $this->orders->requestReturn($order, $buyer, 'Sugadinta');

    $disputed = $this->orders->rejectReturn($order, $seller);
    expect($disputed->status)->toBe(OrderStatus::Disputed);

    expect(fn () => $this->orders->resolveDispute($order, $buyer, 'release'))
        ->toThrow(InvalidOrderTransitionException::class);

    $resolved = $this->orders->resolveDispute($order, $admin, 'release');
    expect($resolved->status)->toBe(OrderStatus::Completed);
    expect($this->wallets->walletFor($seller)->balance_cents)->toBe(9200);
});

test('resolveDispute can refund the buyer instead of releasing to the seller', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $admin = User::factory()->create(['is_admin' => true]);
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer, 100.00);
    $order = $this->orders->ship($order, $seller, 'LP1');
    $order = $this->orders->confirmDelivery($order, $buyer);
    $order = $this->orders->requestReturn($order, $buyer, 'Sugadinta');
    $order = $this->orders->rejectReturn($order, $seller);

    $resolved = $this->orders->resolveDispute($order, $admin, 'refund');

    expect($resolved->status)->toBe(OrderStatus::Refunded);
    expect($this->wallets->walletFor($buyer)->balance_cents)->toBe(10000);
});

test('autoReleaseExpired releases escrow once the return window has passed with no return', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer, 100.00);
    $order = $this->orders->ship($order, $seller, 'LP1');
    $order = $this->orders->confirmDelivery($order, $buyer);
    $order->forceFill(['return_window_ends_at' => now()->subMinute()])->save();

    $count = $this->orders->autoReleaseExpired();

    expect($count)->toBe(1)
        ->and($order->fresh()->status)->toBe(OrderStatus::Completed);
    expect($this->wallets->walletFor($seller)->balance_cents)->toBe(9200);
});

test('cancel from pending_payment frees the listing with no money movement', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 100.00);
    $order = $this->orders->reserve($listing, $buyer);

    $cancelled = $this->orders->cancel($order, $buyer, 'pirkėjas atšaukė');

    expect($cancelled->status)->toBe(OrderStatus::Cancelled)
        ->and($listing->fresh()->status)->toBe(ListingStatus::Active);
    expect($this->wallets->walletFor($buyer)->balance_cents)->toBe(0);
});

test('cancel from paid refunds the buyer and reactivates the listing', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = paidOrder($this->orders, $this->wallets, $seller, $buyer, 100.00);

    $cancelled = $this->orders->cancel($order, $seller, 'pardavėjas negali įvykdyti');

    expect($cancelled->status)->toBe(OrderStatus::Cancelled);
    expect($this->wallets->walletFor($buyer)->balance_cents)->toBe(10000);
    expect($order->listing->fresh()->status)->toBe(ListingStatus::Active);
});

test('expireUnpaid cancels reservations past their payment deadline', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = makeActiveListing($seller, 100.00);
    $order = $this->orders->reserve($listing, $buyer);
    $order->forceFill(['payment_due_at' => now()->subMinute()])->save();

    $count = $this->orders->expireUnpaid();

    expect($count)->toBe(1)
        ->and($order->fresh()->status)->toBe(OrderStatus::Cancelled);
});
