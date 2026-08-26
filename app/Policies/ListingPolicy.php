<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    /**
     * فقط صاحب الإعلان (المتبرع) يقدر يعدّله، وطالما لسه ما وصلش أو انتهت صلاحيته
     */
    public function update(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id
            && ! in_array($listing->status, ['completed', 'expired']);
    }

    /**
     * فقط صاحب الإعلان يقدر يحذفه، وطالما لسه ما استلمه مندوب أو ما اكتملش
     */
    public function delete(User $user, Listing $listing): bool
    {
        return $listing->user_id === $user->id
            && ! in_array($listing->status, ['picked_up', 'completed']);
    }

    /**
     * صاحب الإعلان (المتبرع) أو الجمعية التي حجزته يقدروا يلغوا الحجز، طالما لسه محجوز أو قيد التوصيل
     */
    public function cancel(User $user, Listing $listing): bool
    {
        return ($user->id === $listing->user_id || $user->id === $listing->receiver_id)
            && in_array($listing->status, ['reserved', 'picked_up']);
    }

    /**
     * فقط المتبرع أو الجمعية المستلمة للإعلان المكتمل يقدروا يشوفوا إيصاله
     */
    public function viewReceipt(User $user, Listing $listing): bool
    {
        return ($user->id === $listing->user_id || $user->id === $listing->receiver_id)
            && $listing->status === 'completed';
    }
}
