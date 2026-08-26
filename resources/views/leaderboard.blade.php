<x-guest-layout>
    <div class="space-y-8 w-full max-w-2xl mx-auto py-6">
        
        <!-- هيدر لوحة الصدارة الراقية -->
        <div class="text-center space-y-3 pb-4 border-b border-cream-200">
            <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-amber-500 border border-amber-100 shadow-md shadow-amber-50/50 animate-bounce">
                🏆
            </div>
            <h2 class="text-3xl font-black text-charcoal tracking-tight">لوحة الصدارة الخضراء</h2>
            <p class="text-xs leading-relaxed text-charcoal-muted max-w-md mx-auto">الدليل الرسمي لتصنيف الفنادق والمنشآت الوطنية الأكثر إسهاماً في حفظ النعمة ومكافحة هدر الغذاء لعام 2026.</p>
        </div>

        <!-- قائمة الصدارة كبطاقات مفتوحة بدل الجدول المزدحم -->
        <div class="space-y-3">
            @php $rank = 1; @endphp
            @foreach($donors as $donor)
                <div class="bg-white rounded-2xl border border-cream-200 p-5 flex items-center gap-4 hover:shadow-md transition-all duration-300">
                    <!-- الترتيب الرقمي مع إبراز الثلاثة الأوائل بأيقونات كؤوس وميداليات ملونة -->
                    <div class="w-10 shrink-0 text-center">
                        @if($rank === 1)
                            <span class="text-2xl">🥇</span>
                        @elseif($rank === 2)
                            <span class="text-2xl">🥈</span>
                        @elseif($rank === 3)
                            <span class="text-2xl">🥉</span>
                        @else
                            <span class="text-sm font-black text-charcoal-soft">#{{ $rank }}</span>
                        @endif
                    </div>

                    <!-- الصورة الشخصية للمنشأة أو الحرف الأول كخيار احتياطي -->
                    @if($donor->profile?->avatar)
                        <img class="w-11 h-11 rounded-xl object-cover border border-terracotta-500/10 shrink-0" src="{{ asset('storage/' . $donor->profile->avatar) }}" alt="{{ $donor->name }}">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-terracotta-500/10 text-terracotta-500 flex items-center justify-center font-extrabold text-sm border border-terracotta-500/20 shrink-0">
                            {{ mb_substr($donor->name, 0, 1) }}
                        </div>
                    @endif

                    <div class="flex-grow min-w-0">
                        <p class="text-sm font-extrabold text-charcoal truncate">{{ $donor->profile?->organization_name ?? $donor->name }}</p>
                        <p class="text-[10px] text-charcoal-soft font-semibold mt-1">البلد: {{ $donor->profile?->address ?? 'فلسطين' }}</p>
                    </div>

                    <!-- الأوسمة البيئية المحسوبة برمجياً لكل منشأة -->
                    <span class="{{ $donor->green_badge['class'] }} shrink-0 px-3 py-1 rounded-xl text-[10px] font-black tracking-wide">
                        {{ $donor->green_badge['name'] }}
                    </span>

                    <!-- حجم التبرعات الفعلي المكتمل بنجاح -->
                    <div class="shrink-0 text-left w-24">
                        <p class="text-sm font-extrabold text-charcoal">{{ $donor->completed_meals_count }}</p>
                        <p class="text-[9px] text-charcoal-soft font-bold">وجبة منقذة</p>
                    </div>
                </div>
                @php $rank++; @endphp
            @endforeach
        </div>

        <!-- زر العودة العكسي -->
        <div class="text-center pt-2">
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-charcoal-soft hover:text-charcoal transition-colors">
                ← العودة إلى لوحة التحكم الرئيسية
            </a>
        </div>
    </div>
</x-guest-layout>