<?php

use App\Enums\OrderStatus;
use App\Enums\WalletTransactionReason;
use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use App\Services\WalletService;

function shippingPayload(): array
{
    return [
        'shipping_name' => 'Jonas Jonaitis',
        'shipping_address' => 'Gedimino pr. 1',
        'shipping_city' => 'Vilnius',
        'shipping_postal_code' => 'LT-01103',
        'shipping_phone' => '+37060000000',
    ];
}

test('the full happy path: checkout, pay by wallet, ship, confirm delivery, release', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create(['price' => 100]);

    app(WalletService::class)->credit($buyer, 20000, WalletTransactionReason::OrderRefund);

    $this->actingAs($buyer)
        ->post(route('orders.checkout', $listing))
        ->assertRedirect();

    $order = Order::query()->where('listing_id', $listing->id)->firstOrFail();
    expect($order->status)->toBe(OrderStatus::PendingPayment);
    expect($listing->fresh()->status->value)->toBe('pending_payment');

    $this->actingAs($buyer)
        ->post(route('orders.pay.store', $order), array_merge(shippingPayload(), [
            'payment_method' => 'wallet',
        ]))
        ->assertRedirect(route('orders.show', $order));

    $order->refresh();
    expect($order->status)->toBe(OrderStatus::Paid);
    expect($listing->fresh()->status->value)->toBe('sold');

    $this->actingAs($seller)
        ->post(route('orders.ship', $order), ['tracking_number' => 'LP123'])
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe(OrderStatus::Shipped);

    $this->actingAs($buyer)
        ->post(route('orders.confirm-delivery', $order))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe(OrderStatus::Delivered);
});

test('checkout by card with a valid test number succeeds', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create(['price' => 50]);

    $this->actingAs($buyer)->post(route('orders.checkout', $listing));
    $order = Order::query()->where('listing_id', $listing->id)->firstOrFail();

    $this->actingAs($buyer)
        ->post(route('orders.pay.store', $order), array_merge(shippingPayload(), [
            'payment_method' => 'card',
            'card_number' => '4242 4242 4242 4242',
            'card_expiry' => '12/30',
            'card_cvv' => '123',
        ]))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe(OrderStatus::Paid);
});

test('checkout by card with the decline test number fails validation and does not charge', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create(['price' => 50]);

    $this->actingAs($buyer)->post(route('orders.checkout', $listing));
    $order = Order::query()->where('listing_id', $listing->id)->firstOrFail();

    $this->actingAs($buyer)
        ->post(route('orders.pay.store', $order), array_merge(shippingPayload(), [
            'payment_method' => 'card',
            'card_number' => '4000 0000 0000 0002',
            'card_expiry' => '12/30',
            'card_cvv' => '123',
        ]))
        ->assertSessionHasErrors('payment');

    expect($order->fresh()->status)->toBe(OrderStatus::PendingPayment);
});

test('a user cannot buy their own listing', function () {
    $seller = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create();

    $this->actingAs($seller)
        ->post(route('orders.checkout', $listing))
        ->assertSessionHasErrors('listing');

    expect(Order::query()->where('listing_id', $listing->id)->exists())->toBeFalse();
});

test('two buyers racing to checkout the same listing: the second is blocked', function () {
    $seller = User::factory()->create();
    $buyerOne = User::factory()->create();
    $buyerTwo = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create();

    $this->actingAs($buyerOne)->post(route('orders.checkout', $listing))->assertRedirect();

    $this->actingAs($buyerTwo)
        ->post(route('orders.checkout', $listing))
        ->assertSessionHasErrors('listing');

    expect(Order::query()->where('listing_id', $listing->id)->count())->toBe(1);
});

test('a buyer cannot view or pay for someone else order (IDOR)', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $stranger = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create();

    $this->actingAs($buyer)->post(route('orders.checkout', $listing));
    $order = Order::query()->where('listing_id', $listing->id)->firstOrFail();

    $this->actingAs($stranger)->get(route('orders.show', $order))->assertForbidden();
    $this->actingAs($stranger)->get(route('orders.pay', $order))->assertForbidden();
    $this->actingAs($stranger)
        ->post(route('orders.pay.store', $order), array_merge(shippingPayload(), ['payment_method' => 'wallet']))
        ->assertForbidden();
});

test('only the seller may ship an order, and only once it is paid', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->for($seller)->create();

    $this->actingAs($buyer)->post(route('orders.checkout', $listing));
    $order = Order::query()->where('listing_id', $listing->id)->firstOrFail();

    // Not paid yet — seller can't ship.
    $this->actingAs($seller)
        ->post(route('orders.ship', $order), ['tracking_number' => 'LP1'])
        ->assertSessionHasErrors('order');

    // Buyer (not seller) can never ship.
    $this->actingAs($buyer)
        ->post(route('orders.ship', $order), ['tracking_number' => 'LP1'])
        ->assertForbidden();
});
