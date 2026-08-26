<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-charcoal leading-tight">
            {{ __('الملف التعريفي والسمعة الميدانية للشركاء') }}
        </h2>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6" dir="rtl">
        
        <!-- الكرت العلوي الفخم ببيانات وصور المستخدم وباقات أوسمته البيئية المتوهجة -->
        <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-cream-200 p-8 flex flex-col md:flex-row items-center md:items-start text-center md:text-right gap-6 relative">
            <div class="absolute -top-16 -left-16 w-32 h-32 bg-terracotta-500/10 rounded-full blur-2xl"></div>

            <!-- الصورة الشخصية الفخمة -->
            <div class="w-28 h-28 rounded-3xl overflow-hidden border-2 border-terracotta-500/20 shadow-md flex items-center justify-center bg-terracotta-50 text-terracotta-500 shrink-0">
                @if($user->profile?->avatar)
                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $user->profile->avatar) }}" alt="{{ $user->name }}">
                @else
                    <span class="text-3xl font-extrabold">{{ mb_substr($user->name, 0, 1) }}</span>
                @endif
            </div>

            <!-- الاسم، الدور، والتصنيف البيئي للمنشأة المأخوذ ديناميكياً من السجل المكتمل -->
            <div class="space-y-3 flex-grow pt-2">
                <div class="flex flex-col md:flex-row md:items-center gap-3">
                    <h2 class="text-2xl font-black text-charcoal">{{ $user->profile?->organization_name ?? $user->name }}</h2>
                    <!-- شارة الوسام البيئي للمتبرع -->
                    @if($user->role === 'donor')
                        <span class="{{ $user->green_badge['class'] }} px-2.5 py-0.5 rounded-md text-[10px] font-black tracking-wide animate-pulse">
                            🏆 {{ $user->green_badge['name'] }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-charcoal-soft font-semibold flex items-center justify-center md:justify-start">
                    👤 مسؤول الحساب: {{ $user->name }} | 📍 العنوان: {{ $user->profile?->address ?? 'فلسطين' }}
                </p>

                <!-- التقييم الحقيقي بالنجوم الذهبية من قاعدة البيانات -->
                <div class="flex items-center justify-center md:justify-start gap-2 pt-1">
                    <div class="flex text-amber-400 text-lg">
                        @php
                            $stars = round($user->average_rating);
                        @endphp
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $stars)
                                <span>★</span>
                            @else
                                <span class="text-slate-200">★</span>
                            @endif
                        @endfor
                    </div>
                    <span class="text-xs font-black text-charcoal">{{ $user->average_rating }}</span>
                    <span class="text-[10px] text-charcoal-soft font-bold">({{ $user->ratings_count }} تقييم متبادل)</span>
                </div>
            </div>
        </div>

        <!-- كروت الإنجازات وإحصائيات العمليات الحقيقية للمستفيد -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-charcoal-soft">إجمالي العمليات المكتملة بنجاح</p>
                    <p class="text-3xl font-extrabold text-charcoal mt-2">{{ $achievementsCount }} عملية</p>
                </div>
                <div class="p-3 bg-terracotta-50 text-terracotta-500 rounded-xl">✓</div>
            </div>
            
            <div class="bg-white p-6 rounded-2xl border border-cream-200 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-charcoal-soft">تاريخ الانضمام لعائلة جود</p>
                    <p class="text-sm font-extrabold text-charcoal mt-3">{{ $user->created_at->format('Y-m-d') }} ({{ $user->created_at->diffForHumans() }})</p>
                </div>
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">📅</div>
            </div>
        </div>

        <!-- قائمة التغذية المرجعية والمراجعات النصية (Reviews Feed) -->
        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-cream-200 p-6">
            <h3 class="text-lg font-bold text-charcoal mb-2">أراء ومراجعات الشركاء والمناديب</h3>
            <p class="text-xs text-charcoal-soft mb-6">قائمة بجميع التعليقات والمراجعات التي كتبها الأعضاء الآخرون حول تجربتهم اللوجستية المباشرة معك.</p>

            @if($receivedReviews->isEmpty())
                <div class="text-center py-10 border border-dashed border-cream-300 rounded-2xl">
                    <p class="text-sm text-gray-500">لا توجد مراجعات أو أراء مسجلة في سجل هذا العضو بعد.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($receivedReviews as $review)
                        <div class="p-4 bg-cream-100/50 border border-cream-200 rounded-2xl space-y-2">
                            <div class="flex justify-between items-center">
                                <div class="flex items-center space-x-2 space-x-reverse">
                                    <div class="w-8 h-8 rounded-lg bg-slate-200 text-charcoal flex items-center justify-center font-bold text-xs">
                                        {{ mb_substr($review->rater->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('profile.public', $review->rater_id) }}" class="text-xs font-bold text-charcoal hover:text-terracotta-500 transition-colors">
                                            {{ $review->rater->profile?->organization_name ?? $review->rater->name }}
                                        </a>
                                        <span class="text-[9px] text-charcoal-soft block mt-0.5">{{ $review->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                
                                <!-- النجوم الخاصة بالمراجعة الفردية -->
                                <div class="flex text-amber-400 text-xs">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <span>★</span>
                                        @else
                                            <span class="text-slate-200">★</span>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            <p class="text-xs text-charcoal-muted leading-relaxed pt-1">{{ $review->comment ?? 'مراجعة موثقة بنجاح دون تعليق إضافي.' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>