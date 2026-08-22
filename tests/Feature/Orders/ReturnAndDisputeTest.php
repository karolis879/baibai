<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\WalletTransactionReason;
use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use App\Services\WalletService;

function deliveredOrderViaHttp(User $seller, User $buyer, float $price = 100.00): Order
{
    $listing = Listing::factory()->for($seller)->create(['price' => $price]);
    $orders = app(OrderService::class);
    $wallets = app(WalletService::class);

    $order = $orders->reserve($listing, $buyer);
    $wallets->credit($buyer, $order->amount_cents, WalletTransactionReason::OrderRefund);
    $order = $orders->pay($order, $buyer, PaymentMethod::Wallet, [
        'name' => 'Test', 'address' => 'Test 1', 'city' => 'Vilnius', 'postal_code' => 'LT-00000',
    ]);
    $order = $orders->ship($order, $seller, 'LP1');

    return $orders->confirmDelivery($order, $buyer);
}

test('buyer requests a return, seller approves it, buyer is refunded via HTTP', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = deliveredOrderViaHttp($seller, $buyer, 100.00);

    $this->actingAs($buyer)
        ->post(route('orders.return.request', $order), ['reason' => 'Netiko dydis'])
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe(OrderStatus::ReturnRequested);

    // Only the seller can respond.
    $this->actingAs($buyer)
        ->post(route('orders.return.approve', $order))
        ->assertForbidden();

    $this->actingAs($seller)
        ->post(route('orders.return.approve', $order))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe(OrderStatus::Refunded);
    expect(app(WalletService::class)->walletFor($buyer)->balance_cents)->toBe(10000);
});

test('seller rejecting a return opens a dispute, which only an admin may resolve', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    $order = deliveredOrderViaHttp($seller, $buyer, 100.00);

    $this->actingAs($buyer)->post(route('orders.return.request', $order), ['reason' => 'Sugadinta']);
    $this->actingAs($seller)->post(route('orders.return.reject', $order))->assertRedirect();

    expect($order->fresh()->status)->toBe(OrderStatus::Disputed);

    // A non-admin (even the buyer/seller) cannot resolve it.
    $this->actingAs($buyer)
        ->post(route('admin.disputes.resolve', $order), ['resolution' => 'refund'])
        ->assertForbidden();

    $this->actingAs($admin)
        ->post(route('admin.disputes.resolve', $order), ['resolution' => 'release'])
        ->assertRedirect(route('admin.disputes.index'));

    expect($order->fresh()->status)->toBe(OrderStatus::Completed);
    expect(app(WalletService::class)->walletFor($seller)->balance_cents)->toBe(9200);
});

test('a return cannot be requested outside the return window', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $order = deliveredOrderViaHttp($seller, $buyer, 100.00);

    $order->forceFill(['return_window_ends_at' => now()->subDay()])->save();

    $this->actingAs($buyer)
        ->post(route('orders.return.request', $order), ['reason' => 'Per vėlai'])
        ->assertSessionHasErrors('order');

    expect($order->fresh()->status)->toBe(OrderStatus::Delivered);
});
