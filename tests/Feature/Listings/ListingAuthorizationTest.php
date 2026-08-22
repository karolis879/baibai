<?php

use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;
use App\Services\BiddingService;

test('a guest cannot see the create-listing form', function () {
    $this->get(route('listings.create'))->assertRedirect(route('login'));
});

test('an unverified user is redirected away from creating a listing', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('listings.create'))
        ->assertRedirect(route('verification.notice'));
});

test('an owner can edit their own active listing', function () {
    $owner = User::factory()->create();
    $listing = Listing::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->get(route('listings.edit', $listing))
        ->assertOk();

    $this->actingAs($owner)
        ->put(route('listings.update', $listing), [
            'title' => 'Updated title',
            'category' => $listing->category,
            'condition' => $listing->condition,
            'description' => 'A sufficiently long updated description.',
            'price' => 123.45,
            'city' => $listing->city,
        ])
        ->assertRedirect(route('listings.show', $listing));

    expect($listing->fresh()->title)->toBe('Updated title');
});

test('a stranger cannot edit or delete someone else listing', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $listing = Listing::factory()->for($owner)->create();

    $this->actingAs($stranger)->get(route('listings.edit', $listing))->assertForbidden();
    $this->actingAs($stranger)->delete(route('listings.destroy', $listing))->assertForbidden();

    expect($listing->fresh())->not->toBeNull();
});

test('a listing with a bid can no longer be edited, even by its owner', function () {
    $owner = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = Listing::factory()->for($owner)->create([
        'listing_type' => ListingType::Auction,
        'price' => 10,
        'min_bid_increment' => 1,
        'auction_ends_at' => now()->addDay(),
    ]);

    app(BiddingService::class)->placeBid($listing, $bidder, 11);

    $this->actingAs($owner)->get(route('listings.edit', $listing))->assertForbidden();
});

test('an owner can delete a listing with no bids or orders', function () {
    $owner = User::factory()->create();
    $listing = Listing::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->delete(route('listings.destroy', $listing))
        ->assertRedirect(route('listings.index'));

    expect(Listing::find($listing->id))->toBeNull();
});
