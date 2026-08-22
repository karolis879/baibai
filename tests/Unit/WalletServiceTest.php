<?php

use App\Enums\WalletTransactionReason;
use App\Enums\WalletTransactionType;
use App\Exceptions\InsufficientFundsException;
use App\Models\User;
use App\Services\WalletService;

beforeEach(function () {
    $this->wallets = app(WalletService::class);
});

test('a wallet is created lazily with a zero balance', function () {
    $user = User::factory()->create();

    $wallet = $this->wallets->walletFor($user);

    expect($wallet->balance_cents)->toBe(0)
        ->and($wallet->user_id)->toBe($user->id);
});

test('credit increases the balance and writes a ledger row', function () {
    $user = User::factory()->create();

    $tx = $this->wallets->credit($user, 5000, WalletTransactionReason::OrderRelease);

    expect($tx->type)->toBe(WalletTransactionType::Credit)
        ->and($tx->amount_cents)->toBe(5000)
        ->and($tx->balance_after_cents)->toBe(5000);

    expect($this->wallets->walletFor($user)->balance_cents)->toBe(5000);
});

test('debit decreases the balance and writes a ledger row', function () {
    $user = User::factory()->create();
    $this->wallets->credit($user, 5000, WalletTransactionReason::OrderRelease);

    $tx = $this->wallets->debit($user, 2000, WalletTransactionReason::Withdrawal);

    expect($tx->type)->toBe(WalletTransactionType::Debit)
        ->and($tx->balance_after_cents)->toBe(3000);

    expect($this->wallets->walletFor($user)->balance_cents)->toBe(3000);
});

test('debit refuses to overdraw the wallet', function () {
    $user = User::factory()->create();
    $this->wallets->credit($user, 1000, WalletTransactionReason::OrderRelease);

    expect(fn () => $this->wallets->debit($user, 1001, WalletTransactionReason::Withdrawal))
        ->toThrow(InsufficientFundsException::class);

    expect($this->wallets->walletFor($user)->balance_cents)->toBe(1000);
});

test('credit and debit amounts must be positive', function () {
    $user = User::factory()->create();

    expect(fn () => $this->wallets->credit($user, 0, WalletTransactionReason::OrderRelease))
        ->toThrow(InvalidArgumentException::class);

    expect(fn () => $this->wallets->debit($user, -10, WalletTransactionReason::Withdrawal))
        ->toThrow(InvalidArgumentException::class);
});

test('the ledger balance_after_cents always matches the running balance', function () {
    $user = User::factory()->create();

    $this->wallets->credit($user, 10000, WalletTransactionReason::OrderRelease);
    $this->wallets->debit($user, 3000, WalletTransactionReason::Withdrawal);
    $this->wallets->credit($user, 500, WalletTransactionReason::OrderRefund);

    $wallet = $this->wallets->walletFor($user);
    $history = $wallet->transactions()->reorder()->orderBy('id')->get();

    expect($wallet->balance_cents)->toBe(7500);
    expect($history->pluck('balance_after_cents')->all())->toBe([10000, 7000, 7500]);
});
