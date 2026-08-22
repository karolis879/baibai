<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\WalletTransactionReason;
use App\Models\Listing;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use App\Services\WalletService;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = app(OrderService::class);
        $wallets = app(WalletService::class);

        // One demo order per interesting status, so every state in the UI
        // (buyer view, seller view, admin disputes) is reachable without
        // manually clicking through the whole flow first.
        $this->makeOrder($orders, $wallets, 'paid');
        $this->makeOrder($orders, $wallets, 'shipped');
        $this->makeOrder($orders, $wallets, 'completed');
        $this->makeOrder($orders, $wallets, 'return_requested');
        $this->makeOrder($orders, $wallets, 'disputed');
        $this->makeOrder($orders, $wallets, 'refunded');
    }

    private function makeOrder(OrderService $orders, WalletService $wallets, string $targetStatus): Order
    {
        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $listing = Listing::factory()->for($seller)->create([
            'price' => fake()->randomFloat(2, 20, 300),
        ]);

        $wallets->credit($buyer, 100000, WalletTransactionReason::OrderRefund, meta: ['note' => 'demo seed funding']);

        $order = $orders->reserve($listing, $buyer);
        $order = $orders->pay($order, $buyer, PaymentMethod::Wallet, [
            'name' => $buyer->name,
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'phone' => fake()->phoneNumber(),
        ]);

        if ($targetStatus === 'paid') {
            return $order;
        }

        $order = $orders->ship($order, $seller, strtoupper(fake()->bothify('LP########LT')));

        if ($targetStatus === 'shipped') {
            return $order;
        }

        $order = $orders->confirmDelivery($order, $buyer);

        if ($targetStatus === 'completed') {
            return $orders->release($order, null, 'demo seed: išmokėta iškart demonstracijai');
        }

        $order = $orders->requestReturn($order, $buyer, 'Prekė atvyko pažeista.');

        if ($targetStatus === 'return_requested') {
            return $order;
        }

        if ($targetStatus === 'refunded') {
            return $orders->approveReturn($order, $seller);
        }

        // disputed
        return $orders->rejectReturn($order, $seller);
    }
}
