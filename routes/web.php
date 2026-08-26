<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PrivateChatController;
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;

// 1. الصفحة الرئيسية: صفحة تعريفية عامة للزوار قبل التسجيل، بإحصائيات حقيقية من قاعدة البيانات
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    $completedCount = Listing::where('status', 'completed')->count();
    $activeDrivers = \App\Models\User::where('role', 'driver')->where('status', 'active')->count();
    $partnerCharities = \App\Models\User::where('role', 'receiver')->where('status', 'active')->count();

    return view('welcome', compact('completedCount', 'activeDrivers', 'partnerCharities'));
})->name('welcome');

// 2. مسار لوحة التحكم الرئيسية المطور بالإحصائيات الحقيقية والديناميكية بالكامل
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 3. مسارات الأعضاء المسجلين والمحمية بالـ Auth Middleware
Route::middleware('auth')->group(function () {

    // مسارات الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // مسارات إعلانات الفائض (إنشاء، تعديل، تحديث، حذف، تراجع)
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');
    Route::post('/listings/{listing}/cancel', [ListingController::class, 'cancel'])->name('listings.cancel');

    // مسار حجز الوجبة للجمعيات الخيرية
    Route::post('/listings/{listing}/reserve', [ListingController::class, 'reserve'])->name('listings.reserve');

    // مسارات المندوب والتوصيل اللوجستي (قبول، استلام، تسليم مكتمل)
    Route::post('/listings/{listing}/accept-delivery', [ListingController::class, 'acceptDelivery'])->name('listings.accept-delivery');
    Route::post('/listings/{listing}/pickup-delivery', [ListingController::class, 'pickupDelivery'])->name('listings.pickup-delivery');
    Route::post('/listings/{listing}/complete-delivery', [ListingController::class, 'completeDelivery'])->name('listings.complete-delivery');

    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/listings/{listing}/receipt', [ListingController::class, 'receipt'])->name('listings.receipt');


    Route::post('/api/listings/analyze-image', [ListingController::class, 'analyzeImage'])->name('api.listings.analyze-image');

    // مسار الـ API لجلب وتوليد تقارير الأثر البيئي بالذكاء الاصطناعي للمتبرع
    Route::post('/listings/green-report', [ListingController::class, 'generateGreenReport'])->name('donor.green-report');

    Route::get('/listings/green-report/print', [ListingController::class, 'printGreenReport'])->name('donor.green-report.print');

    Route::post('/donor/tokens', [ListingController::class, 'generateToken'])->name('donor.tokens.generate');

    Route::get('/listings/{listing}/messages', [ListingController::class, 'getMessages'])->name('listings.messages.get');
    Route::post('/listings/{listing}/messages', [ListingController::class, 'sendMessage'])->name('listings.messages.send');

    Route::get('/chat', [PrivateChatController::class, 'index'])->name('chat.index');

    // صفحة الدليل ومستندات المساعدة، بمحتوى مختلف حسب دور المستخدم الحالي
    Route::get('/help', function () {
        return view('help');
    })->name('help');
    Route::get('/chat/messages/{user}', [PrivateChatController::class, 'getMessages'])->name('chat.messages.get');
    Route::post('/chat/messages/{user}', [PrivateChatController::class, 'sendMessage'])->name('chat.messages.send');

    // Route::post('/listings/{listing}/rate', [ListingController::class, 'rate'])->name('listings.rate');

    Route::post('/listings/rate', [ListingController::class, 'rate'])->name('listings.rate');

    Route::get('/users/{user}/profile', [ProfileController::class, 'publicProfile'])->name('profile.public');


    // مسار الـ API لجلب الحالة اللحظية للوجبة والمندوب بشكل حي في الخلفية [2]
    Route::get('/api/listings/{listing}/status', function (\App\Models\Listing $listing) {
        return response()->json([
            'status' => $listing->status,
            'driver_id' => $listing->driver_id,
            'driver_name' => $listing->driver?->name ?? null,
            'driver_phone' => $listing->driver?->profile?->phone ?? null,
        ]);
    })->middleware('auth');

    // مسارات التنبيهات والإشعارات اللحظية والـ API في جرس الإشعارات المطور
    Route::get('/notifications/read-all', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return redirect()->back();
    })->name('notifications.read-all');

    Route::get('/notifications/{id}/read', function ($id) {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $listingId = $notification->data['listing_id'] ?? null;

        if ($listingId) {
            return redirect()->to(route('dashboard') . '#listing-' . $listingId);
        }

        return redirect()->route('dashboard');
    })->name('notifications.read-single');

    Route::get('/api/notifications/unread-count', function () {
        $user = Auth::user();

        if (!$user) return response()->json(['count' => 0, 'unread_messages_count' => 0, 'notifications' => []]);

        // حساب عدد الرسائل الفردية غير المقروءة المستلمة لهذا المستخدم
        $unreadMessagesCount = \App\Models\PrivateMessage::where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'count' => $user->unreadNotifications->count(),
            'unread_messages_count' => $unreadMessagesCount, // تمرير عدّ الرسائل الحقيقي
            'notifications' => $user->unreadNotifications()->take(5)->get()->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->data['message'] ?? '',
                    'time' => $notification->created_at->diffForHumans()
                ];
            })
        ]);
    })->name('api.notifications.unread');

    Route::get('/leaderboard', function () {
        // جلب كافة الجهات المتبرعة النشطة وترتيبها تنازلياً حسب عدد التبرعات المكتملة
        $donors = \App\Models\User::with('profile')
            ->where('role', 'donor')
            ->where('status', 'active')
            ->get()
            ->sortByDesc(function ($user) {
                return $user->completed_meals_count;
            });

        return view('leaderboard', compact('donors'));
    })->name('leaderboard');

    // =========================================================
    // مسارات مدير النظام وحوكمة الحسابات (Approve, Reject, Update Status)
    // =========================================================
    Route::post('/admin/users/{user}/approve', [AdminController::class, 'approve'])->name('admin.users.approve');
    Route::post('/admin/users/{user}/reject', [AdminController::class, 'reject'])->name('admin.users.reject');
    Route::post('/admin/users/{user}/update-status', [AdminController::class, 'updateStatus'])->name('admin.users.update-status');
});

require __DIR__ . '/auth.php';
