<?php

namespace App\Services;

use App\Enums\WalletTransactionReason;
use App\Enums\WalletTransactionType;
use App\Exceptions\InsufficientFundsException;
use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * The only class allowed to change a wallet's balance_cents. Every change is
 * wrapped in a transaction with a row lock (prevents two concurrent
 * credits/debits — e.g. two auto-release commands for the same order, or a
 * withdrawal racing a refund — from reading a stale balance) and produces an
 * append-only WalletTransaction ledger row, so balance_cents is always
 * reconstructable and auditable from the ledger.
 */
class WalletService
{
    public function walletFor(User $user): Wallet
    {
        $wallet = Wallet::query()->where('user_id', $user->id)->first();

        if ($wallet !== null) {
            return $wallet;
        }

        try {
            $wallet = new Wallet;
            $wallet->forceFill(['user_id' => $user->id, 'balance_cents' => 0]);
            $wallet->save();

            return $wallet;
        } catch (UniqueConstraintViolationException) {
            // Lost a race with another request creating the same wallet — fetch what won.
            return Wallet::query()->where('user_id', $user->id)->firstOrFail();
        }
    }

    public function credit(
        User $user,
        int $amountCents,
        WalletTransactionReason $reason,
        ?Order $order = null,
        ?array $meta = null,
    ): WalletTransaction {
        if ($amountCents <= 0) {
            throw new \InvalidArgumentException('Credit amount must be positive.');
        }

        return DB::transaction(function () use ($user, $amountCents, $reason, $order, $meta) {
            $wallet = $this->walletFor($user);
            $wallet = Wallet::query()->whereKey($wallet->id)->lockForUpdate()->firstOrFail();

            $wallet->balance_cents += $amountCents;
            $wallet->save();

            return $this->recordTransaction($wallet, WalletTransactionType::Credit, $amountCents, $reason, $order, $meta);
        });
    }

    /**
     * @throws InsufficientFundsException
     */
    public function debit(
        User $user,
        int $amountCents,
        WalletTransactionReason $reason,
        ?Order $order = null,
        ?array $meta = null,
    ): WalletTransaction {
        if ($amountCents <= 0) {
            throw new \InvalidArgumentException('Debit amount must be positive.');
        }

        return DB::transaction(function () use ($user, $amountCents, $reason, $order, $meta) {
            $wallet = $this->walletFor($user);
            $wallet = Wallet::query()->whereKey($wallet->id)->lockForUpdate()->firstOrFail();

            if ($wallet->balance_cents < $amountCents) {
                throw new InsufficientFundsException('Nepakanka lėšų piniginėje.');
            }

            $wallet->balance_cents -= $amountCents;
            $wallet->save();

            return $this->recordTransaction($wallet, WalletTransactionType::Debit, $amountCents, $reason, $order, $meta);
        });
    }

    private function recordTransaction(
        Wallet $wallet,
        WalletTransactionType $type,
        int $amountCents,
        WalletTransactionReason $reason,
        ?Order $order,
        ?array $meta,
    ): WalletTransaction {
        $transaction = new WalletTransaction;
        $transaction->forceFill([
            'wallet_id' => $wallet->id,
            'type' => $type,
            'amount_cents' => $amountCents,
            'balance_after_cents' => $wallet->balance_cents,
            'reason' => $reason,
            'order_id' => $order?->id,
            'meta' => $meta,
        ]);
        $transaction->save();

        return $transaction;
    }
}
