<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    // Guarded entirely: only WalletService (via forceFill) is allowed to mutate balances.
    protected $guarded = ['*'];

    protected $casts = [
        'balance_cents' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(WalletTransaction::class)->latest();
    }

    public function getBalanceEurosAttribute(): float
    {
        return round($this->balance_cents / 100, 2);
    }
}
