<?php

namespace App\Policies;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function update(User $user, Listing $listing): bool
    {
        return $this->ownerCanStillEdit($user, $listing);
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $this->ownerCanStillEdit($user, $listing);
    }

    private function ownerCanStillEdit(User $user, Listing $listing): bool
    {
        // Only the owner, and only before anyone has committed to buying it
        // (a bid placed, or an order started) — editing price/details out
        // from under an in-flight sale would be unfair to the other side.
        return $user->id === $listing->user_id
            && $listing->status === ListingStatus::Active
            && $listing->bids()->doesntExist();
    }
}
