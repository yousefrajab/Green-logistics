<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // [تحديث أمني]: استيراد سمة تفعيل رموز الـ API من Sanctum [1]

class User extends Authenticatable
{
    // [تحديث أمني]: تفعيل السمة داخل الكلاس لتوليد وحفظ مفاتيح الربط الذكية [1]
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * الحقول المسموح بتعبئتها في قاعدة البيانات
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * الحقول المخفية لأسباب أمنية
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * تحويل صياغة البيانات تلقائياً
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * علاقة المستخدم بملفه الشخصي (One-to-One)
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * علاقة المتبرع بالإعلانات والشحنات (One-to-Many)
     */
    public function listings()
    {
        return $this->hasMany(Listing::class, 'user_id');
    }


    /**
     * [تحديث أمني لوجستي]: حساب إجمالي التبرعات المكتملة الفعلي للمستخدم [1]
     */
    public function getCompletedMealsCountAttribute(): int
    {
        return $this->listings()->where('status', 'completed')->count();
    }

    /**
     * [تحديث تسويقي]: تحديد الوسام البيئي للمنشأة بناءً على إنجازاتها الحقيقية [1, 6]
     */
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


    /**
     * [تحديث أمني لوجستي]: حساب متوسط التقييم الحقيقي للمستخدم بالنجوم [1]
     */
    public function getAverageRatingAttribute(): float
    {
        // نقوم بحساب متوسط حقل rating من جدول التقييمات لهذا المستخدم كـ ratee
        $avg = \App\Models\Rating::where('ratee_id', $this->id)->avg('rating');
        return $avg ? round((float)$avg, 1) : 0.0; // إرجاع القيمة ككسر عشري مثل 4.8 أو 0.0
    }

    /**
     * [تحديث أمني لوجستي]: حساب عدد التقييمات الإجمالي الذي حصل عليه المستخدم [1]
     */
    public function getRatingsCountAttribute(): int
    {
        return \App\Models\Rating::where('ratee_id', $this->id)->count();
    }
}
