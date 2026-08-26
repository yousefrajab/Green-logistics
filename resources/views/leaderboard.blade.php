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

        <!-- جدول الصدارة التفاعلي المذهل -->
        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-cream-200 p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-cream-200 text-right">
                    <thead>
                        <tr class="bg-cream-100/50 rounded-xl">
                            <th class="px-6 py-4 text-xs font-black text-charcoal-muted uppercase">الترتيب</th>
                            <th class="px-6 py-4 text-xs font-black text-charcoal-muted uppercase">المنشأة الشريكة</th>
                            <th class="px-6 py-4 text-xs font-black text-charcoal-muted uppercase">الأوسمة البيئية</th>
                            <th class="px-6 py-4 text-xs font-black text-charcoal-muted uppercase text-left">الوجبات المنقذة</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-cream-200">
                        @php $rank = 1; @endphp
                        @foreach($donors as $donor)
                            <tr class="hover:bg-cream-100/30 transition-colors">
                                <!-- الترتيب الرقمي مع إبراز الثلاثة الأوائل بأيقونات كؤوس وميداليات ملونة -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-black text-charcoal">
                                    @if($rank === 1)
                                        <span class="text-2xl">🥇</span> <span class="text-[10px] text-amber-600 font-extrabold">(الأول)</span>
                                    @elseif($rank === 2)
                                        <span class="text-2xl">🥈</span>
                                    @elseif($rank === 3)
                                        <span class="text-2xl">🥉</span>
                                    @else
                                        #{{ $rank }}
                                    @endif
                                </td>
                                
                                <!-- اسم المنشأة وصورتها -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3 space-x-reverse">
                                        <!-- الصورة الشخصية للمنشأة أو الحرف الأول كخيار احتياطي -->
                                        @if($donor->profile?->avatar)
                                            <img class="w-10 h-10 rounded-xl object-cover border border-terracotta-500/10" src="{{ asset('storage/' . $donor->profile->avatar) }}" alt="{{ $donor->name }}">
                                        @else
                                            <div class="w-10 h-10 rounded-xl bg-terracotta-500/10 text-terracotta-500 flex items-center justify-center font-extrabold text-sm border border-terracotta-500/20">
                                                {{ mb_substr($donor->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="mr-3">
                                            <p class="text-sm font-extrabold text-charcoal">{{ $donor->profile?->organization_name ?? $donor->name }}</p>
                                            <p class="text-[10px] text-charcoal-soft font-semibold mt-1">البلد: {{ $donor->profile?->address ?? 'فلسطين' }}</p>
                                        </div>
                                    </div>
                                </td>

                                <!-- الأوسمة البيئية المحسوبة برمجياً لكل منشأة -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="{{ $donor->green_badge['class'] }} px-3 py-1 rounded-xl text-[10px] font-black tracking-wide animate-pulse">
                                        {{ $donor->green_badge['name'] }}
                                    </span>
                                </td>

                                <!-- حجم التبرعات الفعلي المكتمل بنجاح -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-extrabold text-charcoal text-left">
                                    {{ $donor->completed_meals_count }} وجبة
                                </td>
                            </tr>
                            @php $rank++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- زر العودة العكسي -->
        <div class="text-center pt-2">
            <a href="{{ route('dashboard') }}" class="text-xs font-bold text-charcoal-soft hover:text-charcoal transition-colors">
                ← العودة إلى لوحة التحكم الرئيسية
            </a>
        </div>
    </div>
</x-guest-layout>