<?php

use App\Enums\WalletTransactionReason;
use App\Models\User;
use App\Services\WalletService;

test('a user can view their wallet page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('wallet.show'))
        ->assertOk()
        ->assertSee('0,00');
});

test('a user can withdraw funds they have', function () {
    $user = User::factory()->create();
    app(WalletService::class)->credit($user, 10000, WalletTransactionReason::OrderRelease);

    $this->actingAs($user)
        ->post(route('wallet.withdraw'), ['amount' => 50, 'iban' => 'LT123456789012345678'])
        ->assertRedirect(route('wallet.show'));

    expect(app(WalletService::class)->walletFor($user)->balance_cents)->toBe(5000);
});

test('a user cannot withdraw more than their balance', function () {
    $user = User::factory()->create();
    app(WalletService::class)->credit($user, 1000, WalletTransactionReason::OrderRelease);

    $this->actingAs($user)
        ->post(route('wallet.withdraw'), ['amount' => 50, 'iban' => 'LT123456789012345678'])
        ->assertSessionHasErrors('amount');

    expect(app(WalletService::class)->walletFor($user)->balance_cents)->toBe(1000);
});

test('a guest cannot access the wallet', function () {
    $this->get(route('wallet.show'))->assertRedirect(route('login'));
});
