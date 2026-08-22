<?php

namespace App\Services;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Exceptions\InvalidBidException;
use App\Models\Bid;
use App\Models\Listing;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

class BiddingService
{
    public function __construct(private readonly OrderService $orders) {}

    /**
     * Place a bid on an auction listing. The listing row is locked for the
     * duration of the transaction so two simultaneous bids can never both
     * "win" against the same current price. If the bid meets a configured
     * buy-now price, the auction closes immediately in the same
     * transaction and a pending_payment order is reserved for the bidder.
     */
    public function placeBid(Listing $listing, User $bidder, float $amountEuros): Bid
    {
        return DB::transaction(function () use ($listing, $bidder, $amountEuros) {
            /** @var Listing $listing */
            $listing = Listing::query()->whereKey($listing->id)->lockForUpdate()->firstOrFail();

            if (! $listing->isAuction() || $listing->status !== ListingStatus::Active) {
                throw new InvalidBidException('Šis skelbimas nėra aktyvus aukcionas.');
            }

            if ($listing->auction_ends_at === null || now()->greaterThanOrEqualTo($listing->auction_ends_at)) {
                throw new InvalidBidException('Aukcionas jau baigėsi.');
            }

            if ($listing->user_id === $bidder->id) {
                throw new InvalidBidException('Negalite statyti savo paties aukcione.');
            }

            $amountCents = Money::toCents($amountEuros);
            $currentCents = Money::toCents((string) $listing->price);
            $incrementCents = Money::toCents((string) $listing->min_bid_increment);

            if ($amountCents < $currentCents + $incrementCents) {
                throw new InvalidBidException(sprintf(
                    'Minimalus statymas yra %s €.',
                    number_format(($currentCents + $incrementCents) / 100, 2, ',', '.'),
                ));
            }

            $bid = new Bid;
            $bid->forceFill([
                'listing_id' => $listing->id,
                'user_id' => $bidder->id,
                'amount_cents' => $amountCents,
            ]);
            $bid->save();

            $listing->price = Money::toEuros($amountCents);

            $antiSnipeMinutes = (int) config('marketplace.anti_snipe_minutes');
            if (now()->greaterThanOrEqualTo($listing->auction_ends_at->clone()->subMinutes($antiSnipeMinutes))) {
                $listing->auction_ends_at = $listing->auction_ends_at->clone()->addMinutes($antiSnipeMinutes);
            }

            $listing->save();

            $buyNowCents = $listing->buy_now_price !== null ? Money::toCents((string) $listing->buy_now_price) : null;

            if ($buyNowCents !== null && $amountCents >= $buyNowCents) {
                $this->closeWithWinner($listing, $bidder, $amountCents);
            }

            return $bid;
        });
    }

    /**
     * Scheduled-command entry point: close every auction whose end time has
     * passed. Picks the highest bid as winner (respecting reserve_price —
     * unmet reserves end the auction unsold) and reserves a pending_payment
     * order for them via OrderService, reusing the exact same
     * checkout/pay pipeline as a fixed-price purchase.
     */
    public function closeExpiredAuctions(): int
    {
        $count = 0;

        Listing::query()
            ->where('listing_type', ListingType::Auction->value)
            ->where('status', ListingStatus::Active->value)
            ->where('auction_ends_at', '<=', now())
            ->each(function (Listing $listing) use (&$count) {
                $this->closeAuction($listing);
                $count++;
            });

        return $count;
    }

    private function closeAuction(Listing $listing): void
    {
        DB::transaction(function () use ($listing) {
            $listing = Listing::query()->whereKey($listing->id)->lockForUpdate()->firstOrFail();

            if ($listing->status !== ListingStatus::Active) {
                return;
            }

            $topBid = Bid::query()
                ->where('listing_id', $listing->id)
                ->orderByDesc('amount_cents')
                ->first();

            $reserveCents = $listing->reserve_price !== null ? Money::toCents((string) $listing->reserve_price) : null;

            if ($topBid === null || ($reserveCents !== null && $topBid->amount_cents < $reserveCents)) {
                $listing->status = ListingStatus::EndedNoSale;
                $listing->save();

                return;
            }

            $winner = User::query()->findOrFail($topBid->user_id);
            $this->closeWithWinner($listing, $winner, $topBid->amount_cents);
        });
    }

    private function closeWithWinner(Listing $listing, User $winner, int $amountCents): void
    {
        $listing->winner_id = $winner->id;
        $listing->save();

        $deadlineMinutes = (int) config('marketplace.auction_payment_deadline_hours') * 60;

        $this->orders->reserve($listing, $winner, $amountCents, $deadlineMinutes);
    }
}
