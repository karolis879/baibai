<?php

use App\Enums\ListingType;
use App\Models\Bid;
use App\Models\Listing;
use App\Models\User;

function activeAuction(User $seller, array $overrides = []): Listing
{
    return Listing::factory()->for($seller)->create(array_merge([
        'listing_type' => ListingType::Auction,
        'price' => 50,
        'min_bid_increment' => 5,
        'auction_ends_at' => now()->addDays(2),
    ], $overrides));
}

test('a logged-in user can place a valid bid', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = activeAuction($seller);

    $this->actingAs($bidder)
        ->post(route('bids.store', $listing), ['amount' => 55])
        ->assertRedirect(route('listings.show', $listing));

    expect(Bid::query()->where('listing_id', $listing->id)->count())->toBe(1);
    expect((float) $listing->fresh()->price)->toBe(55.0);
});

test('a bid below the minimum increment fails validation', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = activeAuction($seller);

    $this->actingAs($bidder)
        ->post(route('bids.store', $listing), ['amount' => 52])
        ->assertSessionHasErrors('amount');
});

test('the seller is forbidden from bidding on their own auction', function () {
    $seller = User::factory()->create();
    $listing = activeAuction($seller);

    $this->actingAs($seller)
        ->post(route('bids.store', $listing), ['amount' => 55])
        ->assertForbidden();
});

test('bidding on a fixed-price listing is forbidden', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create(['listing_type' => ListingType::Fixed]);

    $this->actingAs($bidder)
        ->post(route('bids.store', $listing), ['amount' => 55])
        ->assertForbidden();
});

test('a guest cannot place a bid', function () {
    $seller = User::factory()->create();
    $listing = activeAuction($seller);

    $this->post(route('bids.store', $listing), ['amount' => 55])
        ->assertRedirect(route('login'));
});
