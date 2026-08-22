<?php

namespace Database\Seeders;

use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;
use App\Services\BiddingService;
use Illuminate\Database\Seeder;

class BiddingSeeder extends Seeder
{
    public function run(): void
    {
        $bidding = app(BiddingService::class);

        $auctions = Listing::query()->where('listing_type', ListingType::Auction->value)->get();

        foreach ($auctions as $listing) {
            $bidders = User::query()->where('id', '!=', $listing->user_id)->inRandomOrder()->take(random_int(0, 4))->get();

            if ($bidders->isEmpty()) {
                continue;
            }

            $endedAlready = $listing->auction_ends_at?->isPast() ?? false;
            $originalEndsAt = $listing->auction_ends_at;

            if ($endedAlready) {
                // Temporarily reopen so BiddingService's normal validation can
                // place real bids, then restore the original (past) end time
                // so this listing demos `php artisan auctions:close` picking
                // a winner from real bid history.
                $listing->forceFill(['auction_ends_at' => now()->addHour()])->save();
            }

            $current = (float) $listing->price;

            foreach ($bidders as $bidder) {
                $current = round($current + (float) $listing->min_bid_increment + fake()->randomFloat(2, 0, 5), 2);

                try {
                    $bidding->placeBid($listing->fresh(), $bidder, $current);
                } catch (\Throwable) {
                    // Skip a bid that became invalid (e.g. anti-snipe pushed timing around).
                }
            }

            if ($endedAlready) {
                $listing->fresh()->forceFill(['auction_ends_at' => $originalEndsAt])->save();
            }
        }
    }
}
