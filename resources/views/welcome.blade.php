<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'جود') }} — منصة إنقاذ فائض الطعام</title>
    <meta name="description" content="جود تربط المطاعم والفنادق بالجمعيات الخيرية ومناديب التوصيل، عشان الطعام الفائض يوصل لمستحقيه بدل ما يترمى.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #FBF6F0; }
        h1, h2, h3, .font-display { font-family: 'Almarai', 'Cairo', sans-serif; }
        .hero-bg {
            background:
                radial-gradient(circle at 15% 20%, rgba(196, 80, 31, .10), transparent 30%),
                radial-gradient(circle at 85% 60%, rgba(184, 134, 11, .10), transparent 30%),
                #FBF6F0;
        }
        .step-line {
            background-image: repeating-linear-gradient(to bottom, #DE9A6E 0, #DE9A6E 6px, transparent 6px, transparent 14px);
        }
    </style>
</head>
<body class="text-charcoal antialiased">

    <!-- ===================== NAVBAR ===================== -->
    <header class="sticky top-0 z-30 border-b border-cream-300/70 bg-cream/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <div class="flex items-center gap-2.5">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-terracotta-500 text-white shadow-md shadow-terracotta-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l.707.707M12 7a5 5 0 100 10 5 5 0 000-10z" />
                    </svg>
                </div>
                <span class="font-display text-lg font-extrabold">جود</span>
            </div>
            <nav class="hidden items-center gap-8 text-sm font-semibold text-charcoal-muted md:flex">
                <a href="#problem" class="hover:text-terracotta-600 transition-colors">المشكلة</a>
                <a href="#how" class="hover:text-terracotta-600 transition-colors">كيف يعمل</a>
                <a href="#impact" class="hover:text-terracotta-600 transition-colors">أثرنا</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-bold text-charcoal-muted hover:text-charcoal transition-colors">تسجيل الدخول</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-terracotta-500 px-4 py-2.5 text-sm font-bold text-white shadow-md shadow-terracotta-200 transition hover:bg-terracotta-600">انضم الآن</a>
            </div>
        </div>
    </header>

    <!-- ===================== HERO ===================== -->
    <section class="hero-bg">
        <div class="mx-auto max-w-4xl px-6 pb-20 pt-16 text-center md:pt-24">
            <span class="inline-flex items-center gap-2 rounded-full border border-terracotta-200 bg-terracotta-50 px-4 py-1.5 text-xs font-bold text-terracotta-700">
                منصة وطنية لحفظ النعمة
            </span>
            <h1 class="font-display mt-6 text-4xl font-extrabold leading-[1.35] md:text-6xl">
                كل وجبة فائضة<br class="hidden md:block"> <span class="text-terracotta-500">تستاهل توصل</span> لصاحبها الحقيقي
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-charcoal-muted md:text-lg">
                جود بتربط المطاعم والفنادق اللي عندها فائض طعام صالح، بالجمعيات الخيرية ومناديب التوصيل — عشان النعمة توصل مكانها الصح بدل ما تترمى.
            </p>
            <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="w-full rounded-xl bg-terracotta-500 px-8 py-3.5 text-base font-bold text-white shadow-lg shadow-terracotta-200 transition hover:bg-terracotta-600 sm:w-auto">
                    سجّل مؤسستك الآن
                </a>
                <a href="#how" class="w-full rounded-xl border border-charcoal/15 px-8 py-3.5 text-base font-bold text-charcoal transition hover:bg-cream-200 sm:w-auto">
                    إزاي بيشتغل النظام؟
                </a>
            </div>
        </div>
    </section>

    <!-- ===================== PROBLEM ===================== -->
    <section id="problem" class="border-t border-cream-300/70 bg-white/60">
        <div class="mx-auto max-w-5xl px-6 py-20">
            <div class="grid gap-12 md:grid-cols-2 md:items-center">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wide text-honey-600">القصة اللي بدأنا منها</span>
                    <h2 class="font-display mt-3 text-3xl font-extrabold leading-snug">
                        كل يوم، وجبات كتير بتتحفظ ونظيفة وصالحة… وبترمى
                    </h2>
                    <p class="mt-5 leading-8 text-charcoal-muted">
                        فنادق ومطاعم كتير بيتبقى عندها فائض طعام يومي — مطبوخ ولا لسه في تاريخ صلاحيته — مالهاش مكان تروح له. في نفس الوقت، جمعيات خيرية كتير بتدور على مصادر طعام موثوقة ومستمرة لعائلات محتاجة.
                    </p>
                    <p class="mt-4 leading-8 text-charcoal-muted">
                        المشكلة مش في نقص الطعام — المشكلة إن مفيش جسر يوصل بين الاتنين بسرعة وأمان قبل ما ينتهي الوقت. جود اتعملت عشان تكون الجسر ده.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-cream-300 bg-cream-100 p-6 text-center">
                        <p class="font-display text-3xl font-extrabold text-terracotta-500">+{{ $completedCount ?? 0 }}</p>
                        <p class="mt-1 text-xs font-semibold text-charcoal-muted">وجبة تم إنقاذها</p>
                    </div>
                    <div class="rounded-2xl border border-cream-300 bg-cream-100 p-6 text-center">
                        <p class="font-display text-3xl font-extrabold text-honey-600">+{{ $partnerCharities ?? 0 }}</p>
                        <p class="mt-1 text-xs font-semibold text-charcoal-muted">جمعية شريكة</p>
                    </div>
                    <div class="rounded-2xl border border-cream-300 bg-cream-100 p-6 text-center col-span-2">
                        <p class="font-display text-3xl font-extrabold text-terracotta-500">+{{ $activeDrivers ?? 0 }}</p>
                        <p class="mt-1 text-xs font-semibold text-charcoal-muted">مندوب توصيل نشط يعمل الآن</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== HOW IT WORKS ===================== -->
    <section id="how" class="border-t border-cream-300/70">
        <div class="mx-auto max-w-4xl px-6 py-20">
            <div class="text-center">
                <span class="text-xs font-bold uppercase tracking-wide text-honey-600">خطوة بخطوة</span>
                <h2 class="font-display mt-3 text-3xl font-extrabold">إزاي بيشتغل النظام؟</h2>
                <p class="mt-3 text-charcoal-muted">أربع خطوات بس، من لحظة نشر الفائض لحد وصوله فعلياً لمستحقيه</p>
            </div>

            <div class="relative mt-14 space-y-10">
                <div class="absolute right-6 top-4 bottom-4 w-px step-line hidden sm:block"></div>

                <div class="relative flex gap-5">
                    <div class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-terracotta-500 font-display text-lg font-extrabold text-white shadow-md">1</div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-lg">المطعم أو الفندق ينشر الفائض</h3>
                        <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">الجهة المتبرعة (مطعم، فندق، متجر) بتضيف إعلان بسيط عن الطعام الفائض — الكمية، التصنيف، ووقت انتهاء الصلاحية.</p>
                    </div>
                </div>

                <div class="relative flex gap-5">
                    <div class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-terracotta-500 font-display text-lg font-extrabold text-white shadow-md">2</div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-lg">الجمعية الأقرب تحجز</h3>
                        <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">الجمعيات الخيرية الموثقة بتشوف الإعلان لحظياً وتحجزه، والنظام بيرشّح ليها الأقرب جغرافياً والأنسب لسرعة تلف الصنف.</p>
                    </div>
                </div>

                <div class="relative flex gap-5">
                    <div class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-terracotta-500 font-display text-lg font-extrabold text-white shadow-md">3</div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-lg">مندوب توصيل يتكفّل بالنقل</h3>
                        <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">مندوب متاح بيقبل مهمة التوصيل، يستلم من مقر المتبرع، ويوصّل الشحنة للجمعية بأمان وسرعة.</p>
                    </div>
                </div>

                <div class="relative flex gap-5">
                    <div class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-honey-500 font-display text-lg font-extrabold text-white shadow-md">4</div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-lg">تسليم موثّق واكتمال العملية</h3>
                        <p class="mt-1.5 text-sm leading-7 text-charcoal-muted">تسليم فعلي بكود تحقق أمان بين المندوب والجمعية، وتوثيق كامل للعملية — من أول إعلان لحد آخر لقمة وصلت.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== IMPACT / ROLES ===================== -->
    <section id="impact" class="border-t border-cream-300/70 bg-white/60">
        <div class="mx-auto max-w-5xl px-6 py-20">
            <div class="text-center">
                <span class="text-xs font-bold uppercase tracking-wide text-honey-600">مين يقدر ينضم؟</span>
                <h2 class="font-display mt-3 text-3xl font-extrabold">ثلاث جهات، هدف واحد</h2>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <div class="rounded-2xl border border-cream-300 bg-cream-100 p-7">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-terracotta-100 text-terracotta-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 21h18M5 21V9h14v12M8 9V5h8v4" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-bold text-lg">جهة متبرعة</h3>
                    <p class="mt-2 text-sm leading-7 text-charcoal-muted">مطعم أو فندق أو متجر عنده فائض طعام يومي، وعايز يحوّله لأثر بدل ما يترمى.</p>
                </div>
                <div class="rounded-2xl border border-cream-300 bg-cream-100 p-7">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-honey-100 text-honey-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M4 21h16M6 21V8l6-4 6 4v13M9 21v-5h6v5" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-bold text-lg">جهة مستلمة</h3>
                    <p class="mt-2 text-sm leading-7 text-charcoal-muted">جمعية خيرية أو مستودع بيوصّل الطعام لمستحقيه، وعايز مصدر موثوق ومستمر.</p>
                </div>
                <div class="rounded-2xl border border-cream-300 bg-cream-100 p-7">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-terracotta-100 text-terracotta-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 20a2 2 0 100-4 2 2 0 000 4zm11 0a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-bold text-lg">مندوب توصيل</h3>
                    <p class="mt-2 text-sm leading-7 text-charcoal-muted">متطوع أو شركة توصيل، بيوصل الشحنات بين المتبرعين والجمعيات بأمان.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== FINAL CTA ===================== -->
    <section class="border-t border-cream-300/70">
        <div class="mx-auto max-w-3xl px-6 py-20 text-center">
            <h2 class="font-display text-3xl font-extrabold md:text-4xl">جاهز تكون جزء من الأثر؟</h2>
            <p class="mt-4 text-charcoal-muted">التسجيل بياخد دقيقتين بس، وحسابك بيتراجع من الإدارة قبل التفعيل لضمان أمان المنصة لكل الأطراف.</p>
            <div class="mt-8">
                <a href="{{ route('register') }}" class="inline-block rounded-xl bg-terracotta-500 px-10 py-4 text-base font-bold text-white shadow-lg shadow-terracotta-200 transition hover:bg-terracotta-600">
                    سجّل الآن مجاناً
                </a>
            </div>
        </div>
    </section>

    <!-- ===================== FOOTER ===================== -->
    <footer class="border-t border-cream-300/70 bg-cream-200/50">
        <div class="mx-auto max-w-6xl px-6 py-8 text-center text-xs font-semibold text-charcoal-soft">
            جود © {{ date('Y') }} — منصة لوجستية لحفظ النعمة وتقليل هدر الطعام.
        </div>
    </footer>

</body>
</html>
