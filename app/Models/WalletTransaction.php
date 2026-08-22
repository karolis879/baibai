<?php

namespace App\Models;

use App\Enums\WalletTransactionReason;
use App\Enums\WalletTransactionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WalletTransaction extends Model
{
    // Append-only ledger: only WalletService (via forceFill) may write rows here, and never updates them.
    protected $guarded = ['*'];

    protected $casts = [
        'type' => WalletTransactionType::class,
        'reason' => WalletTransactionReason::class,
        'amount_cents' => 'integer',
        'balance_after_cents' => 'integer',
        'meta' => 'array',
    ];

    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function getAmountEurosAttribute(): float
    {
        return round($this->amount_cents / 100, 2);
    }
}
