<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['listing_id', 'user_id', 'message'];

    // العلاقة: كل رسالة تنتمي لمستخدم واحد مرسل (User)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // العلاقة: كل رسالة تنتمي لوجبة شحنة واحدة (Listing)
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }
}