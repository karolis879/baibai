<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bid extends Model
{
    // Guarded entirely: only BiddingService (via forceFill, under a row lock) may create bids.
    protected $guarded = ['*'];

    protected $casts = [
        'amount_cents' => 'integer',
    ];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAmountEurosAttribute(): float
    {
        return round($this->amount_cents / 100, 2);
    }
}
