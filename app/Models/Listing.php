<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Listing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'quantity',
        'category',
        'expiry_time',
        'status',
        'latitude',
        'longitude',
        'address',
        'receiver_id',
        'driver_id',
        'verification_code',
        'image_path',
    ];

    protected $casts = [
        'expiry_time' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function calculateMatchScore($charityUser)
    {
        $lat1 = $this->latitude;
        $lng1 = $this->longitude;
        $lat2 = $charityUser->profile->latitude ?? 31.5000;
        $lng2 = $charityUser->profile->longitude ?? 34.4667;

        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;

        $distanceScore = 100;
        if ($distance > 1) {
            $distanceScore = max(35, 100 - ($distance * 6));
        }

        $hoursRemaining = now()->diffInHours($this->expiry_time, false);
        $perishabilityScore = 100;

        if ($this->category === 'cooked') {
            if ($hoursRemaining < 3) {
                $perishabilityScore = $distance < 5 ? 100 : 35;
            } else {
                $perishabilityScore = 90;
            }
        } elseif ($this->category === 'fresh') {
            $perishabilityScore = 80;
        } else {
            $perishabilityScore = 65;
        }

        $finalScore = round(($distanceScore * 0.6) + ($perishabilityScore * 0.4));

        return min(99, max(40, $finalScore));
    }

    public function items()
    {
        return $this->hasMany(ListingItem::class, 'listing_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'listing_id');
    }
}

