<?php

use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;

test('a seller sees their own listings even when nothing has sold yet', function () {
    $seller = User::factory()->create();
    $stranger = User::factory()->create();

    Listing::factory()->for($seller)->count(2)->create(['listing_type' => ListingType::Fixed]);
    Listing::factory()->for($seller)->create(['listing_type' => ListingType::Auction, 'auction_ends_at' => now()->addDay()]);
    Listing::factory()->for($stranger)->create();

    $response = $this->actingAs($seller)->get(route('listings.mine'));

    $response->assertOk();
    $sellerListings = Listing::query()->where('user_id', $seller->id)->get();

    foreach ($sellerListings as $listing) {
        $response->assertSee($listing->title);
    }

    $strangerListing = Listing::query()->where('user_id', $stranger->id)->first();
    $response->assertDontSee($strangerListing->title);
});

test('the type filter only shows the matching listing type', function () {
    $seller = User::factory()->create();
    $fixed = Listing::factory()->for($seller)->create(['listing_type' => ListingType::Fixed, 'title' => 'Fixed Item']);
    $auction = Listing::factory()->for($seller)->create(['listing_type' => ListingType::Auction, 'title' => 'Auction Item', 'auction_ends_at' => now()->addDay()]);

    $this->actingAs($seller)
        ->get(route('listings.mine', ['type' => 'auction']))
        ->assertSee('Auction Item')
        ->assertDontSee('Fixed Item');

    $this->actingAs($seller)
        ->get(route('listings.mine', ['type' => 'fixed']))
        ->assertSee('Fixed Item')
        ->assertDontSee('Auction Item');
});

test('a guest cannot view my-listings', function () {
    $this->get(route('listings.mine'))->assertRedirect(route('login'));
});
