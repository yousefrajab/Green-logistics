<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\JoudAlertMail;
use App\Services\AIService;
use App\Notifications\NewListingNotification;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewDeliveryTaskNotification;
use App\Services\NotificationService;

use App\Notifications\ReservationCancelledNotification;

class ListingController extends Controller
{
    /**
     * عرض صفحة إضافة إعلان جديد
     */
    public function create()
    {
        $user = Auth::user();

        // حماية برمجية إضافية: فقط المتبرع النشط والموثق يمكنه الإضافة
        if ($user->role !== 'donor' || $user->status !== 'active') {
            return redirect()->route('dashboard')
                ->with('error', 'عذراً، يجب أن يكون حسابك نشطاً وبصلاحية متبرع لتتمكن من إضافة إعلانات فائض.');
        }

        return view('listings.create', compact('user'));
    }

    /**
     * حفظ الإعلان الفردي المستقر والمأمن بالكامل بقاعدة البيانات [8]
     */
    public function store(Request $request, AIService $aiService)
    {
        $user = Auth::user();

        if ($user->role !== 'donor' || $user->status !== 'active') {
            return redirect()->route('dashboard')->with('error', 'عملية غير مصرح بها.');
        }

        // تم إرجاع التحقق للمسار الفردي المستقر، ومسح شرط after:now لتجنب تعارض التوقيت [8]
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'quantity' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'in:cooked,dry,fresh'],
            'expiry_time' => ['required', 'date', 'after:now'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'image' => ['nullable', 'image', 'max:3072'], // صورة الوجبة الكلية
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        $description = $request->description;

        // استدعاء الذكاء الاصطناعي للتعبئة اللفظية عند الحاجة [4]
        if (empty($description)) {
            $aiResult = $aiService->generateDescriptionAndAllergens($request->title);
            $description = $aiResult['description'];
            if (!empty($aiResult['allergens'])) {
                $description .= "\n\n⚠️ " . $aiResult['allergens'];
            }
        }

        // إنشاء الإعلان الفردي المستقر بنسبة 100% في قاعدة البيانات [8]
        $listing = $user->listings()->create([
            'title' => $request->title,
            'description' => $description,
            'quantity' => $request->quantity,
            'category' => $request->category,
            'expiry_time' => $request->expiry_time,
            'address' => $request->address,
            'latitude' => $request->latitude ?? $user->profile->latitude ?? 31.5000,
            'longitude' => $request->longitude ?? $user->profile->longitude ?? 34.4667,
            'image_path' => $imagePath,
        ]);

        // إرسال الإشعارات اللحظية للجمعيات
        $allCharities = \App\Models\User::where('role', 'receiver')->get();
        if ($allCharities->isNotEmpty()) {
            Notification::send($allCharities, new NewListingNotification($listing));
        }

        return redirect()->route('dashboard')
            ->with('success', 'تم نشر إعلان الفائض بنجاح! تم تحديد موقع الـ GPS الفعلي وإشعار الجمعيات.');
    }

    /**
     * تمكين الجمعية من حجز الوجبة الفائضة
     */
    public function reserve(Listing $listing, NotificationService $notificationService)
    {
        $user = Auth::user();

        if ($user->role !== 'receiver' || $user->status !== 'active') {
            return redirect()->back()->with('error', 'عذراً، يجب تفعيل حسابك كجمعية لتتمكن من حجز الوجبات.');
        }

        if ($listing->status !== 'available') {
            return redirect()->back()->with('error', 'عذراً، هذه الوجبة تم حجزها بالفعل من قِبل جهة أخرى.');
        }

        $verificationCode = rand(1000, 9999);

        $listing->update([
            'status' => 'reserved',
            'receiver_id' => $user->id,
            'verification_code' => $verificationCode,
        ]);

        // إرسال بريد إلكتروني للفندق يبلغه بحجز وجبته [8]
        $donor = $listing->user;
        $receiverName = $user->profile?->organization_name ?? $user->name;
        Mail::to($donor->email)->send(new JoudAlertMail(
            'تم حجز وجبتك الفائضة بنجاح!',
            "مرحباً {$donor->name}، نود إعلامك بأن الجمعية الشريكة ({$receiverName}) قد قامت بحجز الوجبة المعروضة باسم ({$listing->title}). جاري الآن البحث وتكليف مندوب نقل للتوصيل.",
            route('dashboard')
        ));

        // جلب المناديب وإرسال التنبيهات
        $activeDrivers = \App\Models\User::with('profile')->where('role', 'driver')->where('status', 'active')->get();

        if ($activeDrivers->isEmpty()) {
            $activeDrivers = \App\Models\User::with('profile')->where('role', 'driver')->get();
        }

        if ($activeDrivers->isNotEmpty()) {
            Notification::send($activeDrivers, new NewDeliveryTaskNotification($listing));

            foreach ($activeDrivers as $driver) {
                $driverPhone = $driver->profile?->phone;
                if ($driverPhone) {
                    $smsText = "مرحبا {$driver->name}، مهمة توصيل جديدة بانتظارك في جود! وجبة: ({$listing->title})، الاستلام من: ({$listing->address}). ادخل لقبولها: " . route('dashboard');
                    $notificationService->sendSMS($driverPhone, $smsText);
                    $notificationService->sendWhatsApp($driverPhone, $smsText);
                }
            }
        }

        return redirect()->route('dashboard')
            ->with('success', 'تم حجز الوجبة بنجاح! تم إرسال تنبيهات بريدية وهاتفية لجميع المناديب للبدء بنقلها إليكم.');
    }

    /**
     * قبول المندوب لتوصيل الطلب
     */
    public function acceptDelivery(Listing $listing)
    {
        $user = Auth::user();

        if ($user->role !== 'driver' || $user->status !== 'active') {
            return redirect()->back()->with('error', 'يجب تفعيل حسابك كمندوب لتتمكن من قبول الطلبات.');
        }

        if ($listing->status !== 'reserved' || !is_null($listing->driver_id)) {
            return redirect()->back()->with('error', 'عذراً، هذا الطلب تم قبوله بالفعل من قِبل مندوب آخر.');
        }

        $listing->update([
            'driver_id' => $user->id,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'تم قبول طلب التوصيل بنجاح! يرجى التوجه لنقطة الاستلام.');
    }

    /**
     * تأكيد استلام المندوب للشحنة من المتبرع (الفندق/المطعم)
     */
    public function pickupDelivery(Listing $listing)
    {
        $user = Auth::user();

        if ($listing->driver_id !== $user->id) {
            return redirect()->back()->with('error', 'عملية غير مصرح بها.');
        }

        $listing->update([
            'status' => 'picked_up',
        ]);

        // إرسال بريد إلكتروني للجمعية الخيرية يبلغها بأن السائق استلم الطعام وهو في طريقه إليها [8]
        $receiver = $listing->receiver;
        if ($receiver) {
            Mail::to($receiver->email)->send(new JoudAlertMail(
                'شحنتكم قيد التوصيل الآن مع المندوب!',
                "أهلاً بنا شريك العطاء في ({$receiver->name})، نود إعلامكم بأن المندوب التفاعلي ({$user->name}) قد استلم الوجبات الفائضة من الفندق بنجاح وهو في طريقه إليكم الآن! يرجى الاستعداد للاستلام وتزويده برمز أمان التحقق المعروض في لوحتكم وهو: ({$listing->verification_code}).",
                route('dashboard')
            ));
        }

        return redirect()->route('dashboard')
            ->with('success', 'تم تأكيد استلام الشحنة من المتبرع. يرجى التوصيل بأمان.');
    }


    /**
     * تأكيد تسليم الشحنة للجمعية بعد مطابقة كود الأمان بنجاح واكتمال الطلب
     */
    public function completeDelivery(Request $request, Listing $listing)
    {
        $user = Auth::user();

        if ($listing->driver_id !== $user->id) {
            return redirect()->back()->with('error', 'عملية غير مصرح بها.');
        }

        $request->validate([
            'verification_code' => ['required', 'integer'],
        ]);

        if ((int)$request->verification_code !== $listing->verification_code) {
            return redirect()->back()->with('error', 'عذراً، رمز تأكيد التسليم غير صحيح! يرجى مراجعة الجمعية المستلمة للحصول على الرمز الصحيح.');
        }

        $listing->update([
            'status' => 'completed',
        ]);

        // [توثيق العملية المكتملة وإرسال إيصالات التبرع الرسمية للبريد الإلكتروني للطرفين] [8]
        $donor = $listing->user;
        $receiver = $listing->receiver;

        // إرسال البريد للفندق (CSR الأثر البيئي والشهادة المعتمدة) [8]
        Mail::to($donor->email)->send(new JoudAlertMail(
            'شكراً لعطائك الموثق! تم توصيل التبرع بنجاح',
            "شريك الاستدامة الفاخر في منشأة ({$donor->name})، تم تسليم الوجبة المتبرع بها باسم ({$listing->title}) بنجاح وبمطابقة كود الأمان للجمعية المستلمة. يمكنك الآن الدخول وتحميل إيصال الاستلام الرسمي وشهادة التقدير البيئية لتبرعاتك من لوحة التحكم الخاصة بك.",
            route('listings.receipt', $listing->id)
        ));

        // إرسال البريد للجمعية (لتأكيد استلام العهدة) [8]
        if ($receiver) {
            Mail::to($receiver->email)->send(new JoudAlertMail(
                'تم استلام وتوثيق معاملة الأغذية بنجاح',
                "أهلاً شريك الخير في ({$receiver->name})، نؤكد لكم نجاح استلام عهدة التبرع باسم ({$listing->title}) من المندوب وتوثيق المعاملة بنجاح في النظام. يمكنك الآن مراجعة وتحميل إيصال الاستلام من لوحة التحكم في الأرشيف.",
                route('listings.receipt', $listing->id)
            ));
        }

        return redirect()->route('dashboard')
            ->with('success', 'رائع! تم تسليم الشحنة وتوثيق المعاملة بنجاح بمطابقة كود الأمان وإرسال الإيصالات بريدياً للجهات.');
    }
    /**
     * عرض صفحة تعديل الإعلان
     */
    public function edit(Listing $listing)
    {
        $user = Auth::user();

        if ($listing->user_id !== $user->id || $listing->status === 'completed') {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك بتعديل هذا الإعلان في حالته الحالية.');
        }

        return view('listings.edit', compact('listing', 'user'));
    }

    /**
     * تحديث بيانات الإعلان الفردي وحفظ إحداثيات وصور التعديل بنجاح [8]
     */
    public function update(Request $request, Listing $listing)
    {
        $user = Auth::user();

        if ($listing->user_id !== $user->id || $listing->status === 'completed') {
            return redirect()->route('dashboard')->with('error', 'عملية غير مصرح بها.');
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'quantity' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'in:cooked,dry,fresh'],
            'expiry_time' => ['required', 'date', 'after:now'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'image' => ['nullable', 'image', 'max:3072'],
        ]);

        $imagePath = $listing->image_path;

        if ($request->hasFile('image')) {
            if ($listing->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($listing->image_path);
            }
            $imagePath = $request->file('image')->store('listings', 'public');
        }

        $listing->update([
            'title' => $request->title,
            'description' => $request->description,
            'quantity' => $request->quantity,
            'category' => $request->category,
            'expiry_time' => $request->expiry_time,
            'address' => $request->address,
            'latitude' => $request->latitude ?? $listing->latitude,
            'longitude' => $request->longitude ?? $listing->longitude,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('dashboard')->with('success', 'تم تحديث بيانات إعلان الفائض وإحداثياته وصورته بنجاح.');
    }

    /**
     * حذف الإعلان نهائياً من النظام
     */
    public function destroy(Listing $listing)
    {
        $user = Auth::user();

        if ($listing->user_id !== $user->id) {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك بحذف هذا الإعلان.');
        }

        if (in_array($listing->status, ['picked_up', 'completed'])) {
            return redirect()->route('dashboard')->with('error', 'لا يمكن حذف إعلان قيد التوصيل أو مكتمل بالفعل.');
        }

        $listing->delete();

        return redirect()->route('dashboard')->with('success', 'تم حذف الإعلان نهائياً من المنصة.');
    }

    /**
     * إلغاء الحجز وإعادة الإتاحة في المنصة
     */
    public function cancel(Listing $listing, NotificationService $notificationService)
    {
        $user = Auth::user();

        if ($user->id !== $listing->user_id && $user->id !== $listing->receiver_id) {
            return redirect()->route('dashboard')->with('error', 'غير مصرح لك بإلغاء حجز هذا الطلب.');
        }

        if (!in_array($listing->status, ['reserved', 'picked_up'])) {
            return redirect()->route('dashboard')->with('error', 'لا يمكن إلغاء الحجز في الحالة الحالية للطلب.');
        }

        $driver = $listing->driver;
        $receiver = $listing->receiver;

        // 1. إرسال تنبيه طارئ بالـ SMS والبريد للمندوب المكلف بالتوصيل (إن وجد) لإخطاره بالتوقف [8, 10]
        if ($driver) {
            $driver->notify(new \App\Notifications\DeliveryCancelledNotification($listing));

            $driverPhone = $driver->profile?->phone;
            if ($driverPhone) {
                $smsText = "⚠️ تنبيه طارئ من جود: تم إلغاء حجز وجبة ({$listing->title}) من قِبل الجمعية/المتبرع. تم إلغاء مهمة التوصيل وتصفيرها رسمياً في حسابك.";
                $notificationService->sendSMS($driverPhone, $smsText);
                $notificationService->sendWhatsApp($driverPhone, $smsText);
            }

            Mail::to($driver->email)->send(new JoudAlertMail(
                '⚠️ تنبيه طارئ: إلغاء مهمة التوصيل الحالية',
                "مرحباً المندوب ({$driver->name})، نود إعلامك بأنه تم إلغاء وإخلاء مسؤولية مهمة التوصيل للطلب رقم ({$listing->id}) باسم ({$listing->title}) بناءً على رغبة الأطراف. يرجى التوقف وعدم التحرك لنقطة الاستلام."
            ));
        }

        // 2. إرسال تنبيه بريد طارئ للجمعية إذا كان المتبرع (الفندق) هو من قام بالإلغاء [8]
        if ($receiver && $user->id === $listing->user_id) {
            $receiver->notify(new \App\Notifications\ReservationCancelledNotification($listing));

            Mail::to($receiver->email)->send(new JoudAlertMail(
                '⚠️ تنبيه طارئ: إلغاء حجز الوجبة من قِبل الفندق',
                "شريك الخير في ({$receiver->name})، نأسف لإعلامكم بأن الجهة المتبرعة بالوجبة المكتملة باسم ({$listing->title}) قد تراجعت وقامت بإلغاء حجز الطلبية لأسباب صحية أو تشغيلية طارئة لدى منشأتهم."
            ));
        }

        // إرجاع حالة الوجبة لتصبح "متاحة" وتصفير المندوب والجمعية وكود الأمان
        $listing->update([
            'status' => 'available',
            'receiver_id' => null,
            'driver_id' => null,
            'verification_code' => null,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'تم إلغاء الحجز بنجاح وإعادة إتاحة الوجبة لجمعيات أخرى في المنصة.');
    }

    /**
     * عرض إيصال الاستلام الموثق
     */
    public function receipt(Listing $listing)
    {
        $user = Auth::user();

        if ($user->id !== $listing->user_id && $user->id !== $listing->receiver_id) {
            abort(403, 'غير مصرح لك بعرض هذا الإيصال.');
        }

        if ($listing->status !== 'completed') {
            return redirect()->route('dashboard')->with('error', 'لا يمكن إصدار إيصال تسليم لوجبة لم تكتمل دورتها اللوجستية بعد.');
        }

        $listing->load(['user.profile', 'receiver.profile', 'driver.profile']);

        return view('listings.receipt', compact('listing'));
    }

    /**
     * فحص وتحليل صورة الطعام بالذكاء الاصطناعي البصري
     */
    public function analyzeImage(Request $request, AIService $aiService)
    {
        $user = Auth::user();

        // حماية برمجية: نفس شرط إضافة الإعلان — فقط المتبرع النشط والموثق يمكنه استهلاك خدمة التحليل البصري
        if ($user->role !== 'donor' || $user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'عذراً، يجب أن يكون حسابك نشطاً وبصلاحية متبرع لاستخدام ميزة التحليل الذكي للصور.'
            ], 403);
        }

        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:3072'],
        ]);

        $result = $aiService->analyzeFoodImage($request->file('image'));

        if (isset($result['is_food']) && $result['is_food'] === false) {
            return response()->json([
                'success' => false,
                'message' => $result['error_message'] ?? 'الصورة المرفوعة لا تحتوي على أطعمة صالحة للتبرع في المنصة.'
            ], 422);
        }

        return response()->json(array_merge(['success' => true], $result));
    }

    /**
     * توليد تقرير الاستدامة والأثر البيئي بالذكاء الاصطناعي
     */
    public function generateGreenReport(AIService $aiService)
    {
        $user = Auth::user();

        if ($user->role !== 'donor') {
            return response()->json(['error' => 'عملية غير مصرح بها.'], 403);
        }

        $organizationName = $user->profile?->organization_name ?? $user->name;
        $completedCount = $user->listings()->where('status', 'completed')->count();

        $reportData = $aiService->generateSustainabilityReport($organizationName, $completedCount);

        return response()->json($reportData);
    }

    /**
     * توليد وطباعة شهادة تقدير شريك الاستدامة الفاخرة للـ PDF
     */
    public function printGreenReport(AIService $aiService)
    {
        $user = Auth::user();

        if ($user->role !== 'donor') {
            abort(403, 'عملية غير مصرح بها.');
        }

        $organizationName = $user->profile?->organization_name ?? $user->name;
        $completedCount = Listing::where('status', 'completed')->count();

        $report = $aiService->generateSustainabilityReport($organizationName, $completedCount);

        return view('listings.green_report_print', compact('organizationName', 'completedCount', 'report'));
    }

    /**
     * توليد مفتاح ربط الكاشير بـ Sanctum
     */
    public function generateToken(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'donor') {
            abort(403, 'غير مصرح لك بتوليد مفاتيح الربط.');
        }

        $request->validate([
            'token_name' => ['required', 'string', 'max:255'],
        ]);

        $token = $user->createToken($request->token_name)->plainTextToken;

        return redirect()->back()->with('success_token', $token);
    }

    /**
     * جلب رسائل المحادثة للرحلة النشطة
     */
    public function getMessages(Listing $listing)
    {
        $user = Auth::user();

        if ($user->id !== $listing->user_id && $user->id !== $listing->receiver_id && $user->id !== $listing->driver_id) {
            return response()->json(['error' => 'غير مصرح لك بدخول هذه المحادثة.'], 403);
        }

        $messages = $listing->messages()
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) use ($user) {
                return [
                    'id' => $m->id,
                    'user_id' => $m->user_id,
                    'user_name' => $m->user->name,
                    'message' => $m->message,
                    'time' => $m->created_at->format('H:i'),
                    'is_me' => $m->user_id === $user->id
                ];
            });

        return response()->json($messages);
    }

    /**
     * إرسال رسالة جديدة في المحادثة الثلاثية المشتركة
     */
    public function sendMessage(Request $request, Listing $listing)
    {
        $user = Auth::user();

        if ($user->id !== $listing->user_id && $user->id !== $listing->receiver_id && $user->id !== $listing->driver_id) {
            return response()->json(['error' => 'عملية غير مصرح بها.'], 403);
        }

        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $message = $listing->messages()->create([
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        return response()->json([
            'success' => true,
            'id' => $message->id,
            'user_name' => $user->name,
            'message' => $message->message,
            'time' => $message->created_at->format('H:i'),
            'is_me' => true
        ]);
    }

    /**
     * تسجيل وتوثيق التقييمات التفاعلية المتبادلة
     */
    public function rate(Request $request)
    {
        $user = Auth::user();

        // [تصفية وفلترة المدخلات تلقائياً]: استبعاد أي تقييم غير معبأ بالكامل (مثل المندوب غير الموجود) قبل التحقق [8]
        $filteredRatings = collect($request->ratings)->filter(function ($rating) {
            return !empty($rating['ratee_id']) && !empty($rating['rating']);
        })->toArray();

        // دمج البيانات المصفاة الخالية من الفراغات في الطلب ليمر التحقق بنجاح [8]
        $request->merge(['ratings' => $filteredRatings]);

        // التحقق من الحقول الممرة بدقة بعد تصفيتها
        $request->validate([
            'listing_id' => ['required', 'exists:listings,id'],
            'ratings' => ['required', 'array', 'min:1'], // يجب أن يتبقى تقييم واحد معبأ على الأقل
            'ratings.*.ratee_id' => ['required', 'exists:users,id'],
            'ratings.*.rating' => ['required', 'integer', 'between:1,5'],
            'ratings.*.comment' => ['nullable', 'string', 'max:500'],
            'ratings.*.type' => ['required', 'string'],
        ]);

        // جلب الوجبة المحددة من قاعدة البيانات
        $listing = Listing::findOrFail($request->listing_id);

        if ($listing->status !== 'completed') {
            return redirect()->back()->with('error', 'لا يمكن تقييم معاملة لم تكتمل بعد.');
        }

        // حماية برمجية: فقط أطراف هذه المعاملة الثلاثة (المتبرع/الجمعية/المندوب) يحق لهم التقييم
        $participantIds = [$listing->user_id, $listing->receiver_id, $listing->driver_id];
        if (!in_array($user->id, $participantIds)) {
            return redirect()->back()->with('error', 'غير مصرح لك بتقييم معاملة لم تكن طرفاً فيها.');
        }

        foreach ($request->ratings as $rData) {
            // حماية برمجية إضافية: يجب أن يكون المُقيَّم أيضاً طرفاً فعلياً في نفس المعاملة، ولا يقيّم المستخدم نفسه
            if (!in_array($rData['ratee_id'], $participantIds) || (int) $rData['ratee_id'] === $user->id) {
                continue;
            }

            \App\Models\Rating::updateOrCreate(
                [
                    'listing_id' => $listing->id,
                    'rater_id' => $user->id,
                    'ratee_id' => $rData['ratee_id'],
                    'type' => $rData['type'],
                ],
                [
                    'rating' => $rData['rating'],
                    'comment' => $rData['comment'] ?? null,
                ]
            );
        }

        return redirect()->route('dashboard')
            ->with('success', 'شكراً لك! تم تسجيل تقييمك ومساهمتك في بناء مجتمع جود الآمن والموثوق.');
    }
}
