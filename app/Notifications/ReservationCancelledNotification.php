<?php

namespace App\Notifications;

use App\Models\Listing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReservationCancelledNotification extends Notification
{
    use Queueable;

    protected Listing $listing;

    public function __construct(Listing $listing)
    {
        $this->listing = $listing;
    }

    public function via($notifiable): array
    {
        return ['database']; // حفظه بجدول الإشعارات ليعرض بجرس الجمعية
    }

    public function toArray($notifiable): array
    {
        return [
            'listing_id' => $this->listing->id,
            'message' => '⚠️ تنبيه طارئ: تم إلغاء تبرع وجبة (' . $this->listing->title . ') التي قمت بحجزها من قِبل الجهة المتبرعة (الفندق).',
        ];
    }
}