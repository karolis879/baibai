<?php

namespace Database\Seeders;

use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->select('id')->get();

        if ($users->isEmpty()) {
            $users = User::factory(10)->create()->take(10);
        }

        foreach ($users as $user) {
            // Mostly fixed-price listings, so browsing/buying is easy to demo.
            Listing::factory()->for($user)->count(3)->create([
                'listing_type' => ListingType::Fixed,
            ]);

            // One auction per seller, ending at a spread of times so some are
            // demoable "right now" via `php artisan auctions:close`.
            $startingPrice = fake()->randomFloat(2, 15, 400);

            Listing::factory()->for($user)->create([
                'listing_type' => ListingType::Auction,
                'price' => $startingPrice,
                'starting_price' => $startingPrice,
                'min_bid_increment' => fake()->randomElement([1, 2, 5]),
                'auction_ends_at' => fake()->randomElement([
                    now()->subMinutes(5), // already ended, unclosed — demoable via auctions:close
                    now()->addMinutes(90), // ending soon
                    now()->addDays(fake()->numberBetween(2, 9)),
                ]),
            ]);
        }
    }
}
