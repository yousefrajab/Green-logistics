<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function update(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id
            && ! in_array($listing->status, ['completed', 'expired']);
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id
            && ! in_array($listing->status, ['picked_up', 'completed']);
    }

    public function cancel(User $user, Listing $listing): bool
    {
        return ($user->id === $listing->user_id || $user->id === $listing->receiver_id)
            && in_array($listing->status, ['reserved', 'picked_up']);
    }

    public function viewReceipt(User $user, Listing $listing): bool
    {
        return ($user->id === $listing->user_id || $user->id === $listing->receiver_id)
            && $listing->status === 'completed';
    }
}

