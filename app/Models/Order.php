<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // Fully guarded: only OrderService (via forceFill, inside a transaction, with a status-history
    // entry written alongside every change) is allowed to create or mutate orders.
    protected $guarded = ['*'];

    protected $casts = [
        'status' => OrderStatus::class,
        'payment_method' => PaymentMethod::class,
        'amount_cents' => 'integer',
        'fee_cents' => 'integer',
        'seller_net_cents' => 'integer',
        'payment_due_at' => 'datetime',
        'paid_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'return_requested_at' => 'datetime',
        'return_window_ends_at' => 'datetime',
        'disputed_at' => 'datetime',
        'completed_at' => 'datetime',
        'refunded_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->oldest();
    }

    public function isBuyer(?User $user): bool
    {
        return $user !== null && $user->id === $this->buyer_id;
    }

    public function isSeller(?User $user): bool
    {
        return $user !== null && $user->id === $this->seller_id;
    }

    public function getAmountEurosAttribute(): float
    {
        return round($this->amount_cents / 100, 2);
    }

    public function getFeeEurosAttribute(): float
    {
        return round($this->fee_cents / 100, 2);
    }

    public function getSellerNetEurosAttribute(): float
    {
        return round($this->seller_net_cents / 100, 2);
    }
}
