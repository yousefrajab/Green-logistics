<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\User; // [تحديث هام]: استيراد موديل المستخدم المفقود لحل مشكلة التوجيه [1]

class ProfileController extends Controller
{
    /**
     * عرض صفحة تعديل الملف الشخصي
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * تحديث بيانات الحساب والملف الشخصي بالكامل
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // 1. التحقق من المدخلات بدقة بالغة
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone' => ['required', 'string', 'max:20'],
            'organization_name' => ['required_if:role,donor,receiver', 'nullable', 'string', 'max:255'],
            'address' => ['required_if:role,donor,receiver', 'nullable', 'string', 'max:500'],
            'license_number' => ['required_if:role,receiver', 'nullable', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // الصورة اختيارية وبحجم أقصى 2 ميجابايت
        ]);

        // [كود الأمان الذاتي - Self-Healing Database State]
        // إذا كان الحساب الحالي لا يملك سطراً في جدول profiles (مثل الأدمن)، ننشئه له فوراً تلقائياً
        if (!$user->profile) {
            $user->profile()->create([
                'phone' => $request->phone,
                'organization_name' => $request->organization_name,
                'address' => $request->address,
                'license_number' => $request->license_number,
            ]);
            $user->load('profile'); // إعادة تحميل العلاقة في النظام
        }

        // 2. تحديث بيانات المستخدم الأساسية
        $user->fill([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // 3. تجهيز بيانات الملف الشخصي الإضافية للشركاء
        $profileData = [
            'phone' => $request->phone,
            'organization_name' => $request->organization_name,
            'address' => $request->address,
            'license_number' => $request->license_number,
        ];

        // 4. معالجة رفع الصورة الشخصية (الأفاتار) بآمان
        if ($request->hasFile('avatar')) {
            // استخدام المعامل الآمن ?-> للتأكد من عدم حدوث انهيار
            if ($user->profile?->avatar) {
                Storage::disk('public')->delete($user->profile->avatar);
            }

            // رفع الصورة الجديدة وتخزينها في مجلد avatars العام
            $path = $request->file('avatar')->store('avatars', 'public');
            $profileData['avatar'] = $path;
        }

        // تحديث جدول الـ Profile المرتبط بالمستخدم
        $user->profile()->update($profileData);

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * تحديث كلمة المرور بشكل مستقل للآمان
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return Redirect::route('profile.edit')->with('status', 'password-updated');
    }

    /**
     * حذف حساب المستخدم نهائياً
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        if ($user->profile?->avatar) {
            Storage::disk('public')->delete($user->profile->avatar);
        }

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * عرض الصفحة الفنية الفخمة للملف الشخصي العام والسمعة المفتوحة للأعضاء [8]
     */
    public function publicProfile(User $user)
    {
        // تحميل البيانات والتقييمات الواردة لهذا المستخدم مع أصحابها [8]
        $user->load(['profile', 'listings']);
        
        $receivedReviews = \App\Models\Rating::with('rater.profile')
            ->where('ratee_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // حساب الإنجاز الكلي الحقيقي للمستخدم بناءً على دوره الفعلي في المنصة
        $achievementsCount = 0;
        if ($user->role === 'donor') {
            $achievementsCount = $user->listings()->where('status', 'completed')->count();
        } elseif ($user->role === 'receiver') {
            $achievementsCount = \App\Models\Listing::where('receiver_id', $user->id)->where('status', 'completed')->count();
        } elseif ($user->role === 'driver') {
            $achievementsCount = \App\Models\Listing::where('driver_id', $user->id)->where('status', 'completed')->count();
        }

        return view('profile.public', compact('user', 'receivedReviews', 'achievementsCount'));
    }
}