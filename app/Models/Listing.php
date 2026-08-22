<?php

namespace App\Models;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'category',
        'condition',
        'description',
        'price',
        'city',
        'phone',
        'email',
        'listing_type',
        'starting_price',
        'min_bid_increment',
        'buy_now_price',
        'reserve_price',
        'auction_ends_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'starting_price' => 'decimal:2',
        'min_bid_increment' => 'decimal:2',
        'buy_now_price' => 'decimal:2',
        'reserve_price' => 'decimal:2',
        'listing_type' => ListingType::class,
        'status' => ListingStatus::class,
        'auction_ends_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ListingImage::class)->where('is_primary', true);
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class)->latest();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function getPrimaryImageUrlAttribute(): ?string
    {
        // If it's already loaded, use it directly to avoid extra queries.
        if ($this->relationLoaded('primaryImage')) {
            return $this->primaryImage?->url;
        }

        return $this->primaryImage?->url;
    }

    public function isAuction(): bool
    {
        return $this->listing_type === ListingType::Auction;
    }

    public function minNextBid(): float
    {
        return round((float) $this->price + (float) $this->min_bid_increment, 2);
    }
}
