<?php

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\OrderStatus;
use App\Exceptions\InvalidBidException;
use App\Models\Listing;
use App\Models\User;
use App\Services\BiddingService;

function makeAuctionListing(User $seller, array $overrides = []): Listing
{
    return Listing::factory()->for($seller)->create(array_merge([
        'listing_type' => ListingType::Auction,
        'price' => 50.00,
        'starting_price' => 50.00,
        'min_bid_increment' => 5.00,
        'auction_ends_at' => now()->addDays(3),
    ], $overrides));
}

beforeEach(function () {
    $this->bidding = app(BiddingService::class);
});

test('a valid bid raises the listing price and records the bid', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = makeAuctionListing($seller);

    $bid = $this->bidding->placeBid($listing, $bidder, 55.00);

    expect($bid->amount_cents)->toBe(5500)
        ->and((float) $listing->fresh()->price)->toBe(55.00);
});

test('a bid below the minimum increment is rejected', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = makeAuctionListing($seller);

    expect(fn () => $this->bidding->placeBid($listing, $bidder, 52.00))
        ->toThrow(InvalidBidException::class);
});

test('a seller cannot bid on their own auction', function () {
    $seller = User::factory()->create();
    $listing = makeAuctionListing($seller);

    expect(fn () => $this->bidding->placeBid($listing, $seller, 55.00))
        ->toThrow(InvalidBidException::class);
});

test('bidding after the auction has ended is rejected', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = makeAuctionListing($seller, ['auction_ends_at' => now()->subMinute()]);

    expect(fn () => $this->bidding->placeBid($listing, $bidder, 55.00))
        ->toThrow(InvalidBidException::class);
});

test('a late bid extends the auction end time (anti-snipe)', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $endsAt = now()->addSeconds(30);
    $listing = makeAuctionListing($seller, ['auction_ends_at' => $endsAt]);

    $this->bidding->placeBid($listing, $bidder, 55.00);

    $fresh = $listing->fresh();
    expect($fresh->auction_ends_at->greaterThan($endsAt))->toBeTrue();
});

test('meeting the buy-now price closes the auction immediately and reserves an order', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = makeAuctionListing($seller, ['buy_now_price' => 80.00]);

    $this->bidding->placeBid($listing, $bidder, 80.00);

    $fresh = $listing->fresh();
    expect($fresh->status)->toBe(ListingStatus::PendingPayment)
        ->and($fresh->winner_id)->toBe($bidder->id);

    $order = $fresh->orders()->latest()->first();
    expect($order)->not->toBeNull()
        ->and($order->status)->toBe(OrderStatus::PendingPayment)
        ->and($order->amount_cents)->toBe(8000)
        ->and($order->buyer_id)->toBe($bidder->id);
});

test('closeExpiredAuctions picks the highest bidder as winner', function () {
    $seller = User::factory()->create();
    $low = User::factory()->create();
    $high = User::factory()->create();
    $listing = makeAuctionListing($seller, ['auction_ends_at' => now()->addMinute()]);

    $this->bidding->placeBid($listing, $low, 55.00);
    $this->bidding->placeBid($listing, $high, 65.00);

    $listing->forceFill(['auction_ends_at' => now()->subMinute()])->save();

    $count = $this->bidding->closeExpiredAuctions();

    expect($count)->toBe(1);

    $fresh = $listing->fresh();
    expect($fresh->status)->toBe(ListingStatus::PendingPayment)
        ->and($fresh->winner_id)->toBe($high->id);

    $order = $fresh->orders()->latest()->first();
    expect($order->amount_cents)->toBe(6500)
        ->and($order->buyer_id)->toBe($high->id);
});

test('closeExpiredAuctions ends a listing with no bids as unsold', function () {
    $seller = User::factory()->create();
    $listing = makeAuctionListing($seller, ['auction_ends_at' => now()->subMinute()]);

    $this->bidding->closeExpiredAuctions();

    expect($listing->fresh()->status)->toBe(ListingStatus::EndedNoSale);
});

test('closeExpiredAuctions ends the auction unsold if the reserve price was not met', function () {
    $seller = User::factory()->create();
    $bidder = User::factory()->create();
    $listing = makeAuctionListing($seller, [
        'reserve_price' => 200.00,
        'auction_ends_at' => now()->addMinute(),
    ]);

    $this->bidding->placeBid($listing, $bidder, 55.00);
    $listing->forceFill(['auction_ends_at' => now()->subMinute()])->save();

    $this->bidding->closeExpiredAuctions();

    expect($listing->fresh()->status)->toBe(ListingStatus::EndedNoSale);
});
