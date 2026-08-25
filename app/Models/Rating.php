<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    protected $fillable = [
        'listing_id',
        'rater_id',
        'ratee_id',
        'rating',
        'comment',
        'type'
    ];

    // العلاقة: التقييم ينتمي لوجبة شحنة واحدة مكتملة
    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'listing_id');
    }

    // العلاقة: التقييم ينتمي لمستخدم واحد مرسل قام بالتقييم (Rater)
    public function rater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rater_id');
    }

    // العلاقة: التقييم ينتمي لمستخدم واحد تم تقييمه (Ratee)
    public function ratee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ratee_id');
    }
}