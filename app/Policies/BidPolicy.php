<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\User;

class BidPolicy
{
    public function create(User $user, Listing $listing): bool
    {
        return $listing->listing_type === ListingType::Auction
            && $listing->status === ListingStatus::Active
            && $listing->user_id !== $user->id;
    }
}
