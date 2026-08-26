<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function listings()
    {
        return $this->hasMany(Listing::class, 'user_id');
    }

    public function getCompletedMealsCountAttribute(): int
    {
        return $this->listings()->where('status', 'completed')->count();
    }

    public function getGreenBadgeAttribute(): array
    {
        $count = $this->completed_meals_count;

        if ($count >= 100) {
            return [
                'name' => 'شريك بلاتيني',
                'class' => 'bg-indigo-50 text-indigo-700 border border-indigo-200'
            ];
        } elseif ($count >= 50) {
            return [
                'name' => 'شريك ذهبي',
                'class' => 'bg-amber-50 text-amber-700 border border-amber-200'
            ];
        } elseif ($count >= 10) {
            return [
                'name' => 'شريك فضي',
                'class' => 'bg-slate-100 text-slate-700 border border-slate-200'
            ];
        } elseif ($count >= 1) {
            return [
                'name' => 'شريك برونزي',
                'class' => 'bg-orange-50 text-orange-700 border border-orange-200'
            ];
        }

        return [
            'name' => 'عضو جديد',
            'class' => 'bg-gray-50 text-gray-500 border border-gray-200'
        ];
    }

    public function getAverageRatingAttribute(): float
    {
        $avg = \App\Models\Rating::where('ratee_id', $this->id)->avg('rating');
        return $avg ? round((float)$avg, 1) : 0.0;
    }

    public function getRatingsCountAttribute(): int
    {
        return \App\Models\Rating::where('ratee_id', $this->id)->count();
    }
}

