<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold text-terracotta-600">مركز المساعدة</p>
            <h2 class="font-display mt-1 text-2xl font-extrabold text-charcoal">الدليل ومستندات المساعدة</h2>
        </div>
    </x-slot>

    <div class="space-y-6" dir="rtl" x-data="{ open: 'start' }">

        <!-- مقدمة سريعة -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-sm">
            <p class="text-sm leading-8 text-charcoal-muted">
                الدليل ده هيشرحلك خطوة بخطوة إزاي تستخدم منصة جود حسب دورك الحالي
                (<span class="font-bold text-charcoal">{{ Auth::user()->role === 'donor' ? 'جهة متبرعة' : (Auth::user()->role === 'receiver' ? 'جهة مستلمة' : (Auth::user()->role === 'driver' ? 'مندوب توصيل' : 'مدير النظام')) }}</span>).
                لو محتاج مساعدة إضافية، تواصل مع فريق الدعم على البريد الموضح في آخر الصفحة.
            </p>
        </div>

        @if(Auth::user()->role === 'donor')
        <!-- ===================== دليل المتبرع ===================== -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-sm space-y-5">
            <h3 class="font-display text-lg font-bold text-charcoal">🏨 دليل الجهة المتبرعة</h3>

            <div class="space-y-4">
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">1. إضافة إعلان فائض طعام</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">من زر "إضافة إعلان فائض" في القائمة الجانبية، اكتب عنوان الوجبة، الكمية، والتصنيف، وحدد وقت انتهاء الصلاحية والعنوان. تقدر ترفع صورة والنظام يحلّلها بالذكاء الاصطناعي ويعبّي البيانات تلقائياً.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">2. متابعة الحجز والتوصيل</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">بعد ما جمعية تحجز الوجبة، هتلاقيها في قسم "متابعة الشحنات النشطة" في لوحة التحكم، وتقدر تفتح غرفة تنسيق مباشرة (شات) مع الجمعية والمندوب.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">3. الإيصال وتقييم المندوب</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">بعد اكتمال التوصيل، تقدر تحمّل إيصال رسمي للعملية، وتقيّم المندوب اللي وصّل الشحنة من نفس صف الجدول.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">4. تقرير الاستدامة (AI Green Report)</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">لما يكون عندك تبرعات مكتملة، تقدر تولّد تقرير أثر بيئي ومسؤولية مجتمعية (CO₂ ومياه موفرة) بضغطة زر، وتطبعه كشهادة رسمية.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">5. ربط نظام الكاشير (API)</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">من "بوابة المطورين" أسفل لوحة التحكم، تقدر تولّد مفتاح ربط آمن (Token) عشان نظام الكاشير في الفندق ينشر الفائض تلقائياً من غير تدخل يدوي.</p>
                </div>
            </div>
        </div>
        @endif

        @if(Auth::user()->role === 'receiver')
        <!-- ===================== دليل الجمعية ===================== -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-sm space-y-5">
            <h3 class="font-display text-lg font-bold text-charcoal">🕌 دليل الجهة المستلمة</h3>

            <div class="space-y-4">
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">1. تصفح وحجز الوجبات المتاحة</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">في لوحة التحكم هتلاقي كل الإعلانات المتاحة حالياً من كل المتبرعين. اضغط "حجز وتنسيق الاستلام" على أي وجبة تناسبكم.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">2. كود التحقق الأمني</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">بعد الحجز، النظام بيولّد كود تحقق من 4 أرقام. لازم تدّوه للمندوب عند التسليم الفعلي — المندوب مش هيقدر يوثّق اكتمال التسليم من غير الكود ده، وده بيحمي العملية من التلاعب.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">3. التنسيق المباشر</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">تقدر تتواصل مباشرة مع المتبرع والمندوب من غرفة التنسيق المرتبطة بكل حجز، أو من مركز الرسائل الموحد لأي عضو تاني بالمنصة.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">4. إلغاء حجز</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">لو ظرف طارئ منعكم من استلام وجبة محجوزة، تقدروا تلغوا الحجز وترجع الوجبة متاحة لجمعيات تانية فوراً.</p>
                </div>
            </div>
        </div>
        @endif

        @if(Auth::user()->role === 'driver')
        <!-- ===================== دليل المندوب ===================== -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-sm space-y-5">
            <h3 class="font-display text-lg font-bold text-charcoal">🚚 دليل مندوب التوصيل</h3>

            <div class="space-y-4">
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">1. قبول مهمة توصيل</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">هتوصلك رسالة SMS أو واتساب فور توفر مهمة جديدة، وتقدر كمان تشوف كل المهام المتاحة في لوحة التحكم وتقبل الأقرب ليك.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">2. الاستلام من المتبرع</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">بعد ما توصل لمقر المتبرع وتستلم الشحنة فعلياً، اضغط "تأكيد استلام الشحنة" في لوحة التحكم.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">3. التسليم للجمعية بكود التحقق</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">عند التسليم، اطلب من الجمعية كود التحقق المكوّن من 4 أرقام واكتبه في النظام لتأكيد اكتمال التسليم رسمياً — العملية معتمدة عليه ولن تكتمل بدونه.</p>
                </div>
            </div>
        </div>
        @endif

        @if(Auth::user()->role === 'admin')
        <!-- ===================== دليل الأدمن ===================== -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-sm space-y-5">
            <h3 class="font-display text-lg font-bold text-charcoal">⚙️ دليل مدير النظام</h3>

            <div class="space-y-4">
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">1. مراجعة الحسابات الجديدة</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">أي حساب جديد (متبرع، جمعية، أو مندوب) بيبدأ بحالة "بانتظار التوثيق" تلقائياً. راجع بياناته من جدول "طلبات توثيق وتفعيل الحسابات" ووافق أو ارفض بضغطة زر.</p>
                </div>
                <div class="rounded-2xl border border-cream-200 bg-cream-100 p-5">
                    <h4 class="font-bold text-charcoal">2. تعليق أو تفعيل حساب قائم</h4>
                    <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">تقدر تغيّر حالة أي مستخدم في أي وقت (تفعيل / تعليق) من نفس لوحة التحكم لو لاحظت مخالفة أو محتاج توقف حساب مؤقتاً.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- ===================== أسئلة شائعة عامة ===================== -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-sm">
            <h3 class="font-display text-lg font-bold text-charcoal mb-4">أسئلة شائعة</h3>
            <div class="divide-y divide-cream-200">
                <div class="py-4">
                    <button type="button" @click="open = (open === 'status' ? '' : 'status')" class="flex w-full items-center justify-between text-right">
                        <span class="font-bold text-sm text-charcoal">ليه حسابي "بانتظار توثيق الإدارة"؟</span>
                        <span class="text-terracotta-500" x-text="open === 'status' ? '−' : '+'"></span>
                    </button>
                    <p x-show="open === 'status'" x-transition class="mt-3 text-sm leading-7 text-charcoal-muted" style="display: none;">
                        عشان أمان المنصة، كل حساب جديد (متبرع أو جمعية أو مندوب) لازم يراجعه أحد المسؤولين ويوافق عليه الأول قبل ما يقدر ينشر أو يحجز أو يقبل مهام. المراجعة عادة بتاخد وقت قصير.
                    </p>
                </div>
                <div class="py-4">
                    <button type="button" @click="open = (open === 'code' ? '' : 'code')" class="flex w-full items-center justify-between text-right">
                        <span class="font-bold text-sm text-charcoal">إيه هو كود التحقق اللي بيظهر عند التسليم؟</span>
                        <span class="text-terracotta-500" x-text="open === 'code' ? '−' : '+'"></span>
                    </button>
                    <p x-show="open === 'code'" x-transition class="mt-3 text-sm leading-7 text-charcoal-muted" style="display: none;">
                        رقم من 4 خانات بيتولّد تلقائياً عند حجز أي وجبة. الجمعية بتديه للمندوب وقت الاستلام الفعلي، والمندوب بيدخّله في النظام لتوثيق اكتمال التسليم — ده بيمنع أي تلاعب أو تسجيل تسليم وهمي.
                    </p>
                </div>
                <div class="py-4">
                    <button type="button" @click="open = (open === 'contact' ? '' : 'contact')" class="flex w-full items-center justify-between text-right">
                        <span class="font-bold text-sm text-charcoal">محتاج مساعدة مش موجودة هنا؟</span>
                        <span class="text-terracotta-500" x-text="open === 'contact' ? '−' : '+'"></span>
                    </button>
                    <p x-show="open === 'contact'" x-transition class="mt-3 text-sm leading-7 text-charcoal-muted" style="display: none;">
                        راسلنا من مركز الرسائل الموحد، أو تواصل معنا على البريد الإلكتروني الموضح في إعدادات المنصة.
                    </p>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
