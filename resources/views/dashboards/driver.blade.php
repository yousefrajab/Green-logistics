<div class="space-y-6" dir="rtl">

    <!-- عرض الإشعارات -->
    @if(session('success'))
        <div class="bg-emerald-50 border-r-4 border-emerald-500 p-4 rounded-xl shadow-sm">
            <p class="text-sm font-semibold text-emerald-800">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border-r-4 border-rose-500 p-4 rounded-xl shadow-sm">
            <p class="text-sm font-semibold text-rose-800">{{ session('error') }}</p>
        </div>
    @endif

    <!-- 1. الشحنات النشطة الحالية -->
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-100 p-6">
        <h3 class="text-lg font-bold text-slate-900 mb-4">شحناتي النشطة الحالية</h3>
        
        @php
            $myActiveDeliveries = \App\Models\Listing::with(['user.profile', 'receiver.profile', 'items'])
                ->where('driver_id', Auth::user()->id)
                ->whereIn('status', ['reserved', 'picked_up'])
                ->get();
        @endphp

        @if($myActiveDeliveries->isEmpty())
            <p class="text-sm text-slate-400">ليس لديك أي شحنات قيد التوصيل حالياً. تصفح الطلبات المتاحة في الأسفل للبدء.</p>
        @else
            <div class="grid grid-cols-1 gap-6">
                @foreach($myActiveDeliveries as $delivery)
                    <div id="listing-{{ $delivery->id }}" class="listing-card-target border border-slate-100 rounded-2xl p-6 bg-slate-50/50 flex flex-col md:flex-row justify-between items-start md:items-center scroll-mt-24 transition-all duration-300">
                        <div class="space-y-3 w-full md:max-w-2xl">
                            <div class="flex items-center space-x-2 space-x-reverse">
                                <h4 class="text-md font-bold text-slate-900">{{ $delivery->title }}</h4>
                                @if($delivery->status === 'reserved')
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-yellow-50 text-yellow-700 border border-yellow-200">تم القبول - توجه للاستلام</span>
                                @else
                                    <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-blue-50 text-blue-700 border border-blue-200">قيد التوصيل للجمعية</span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-400 font-semibold">📦 كمية الصنف الأول: {{ $delivery->quantity }} | 📁 تصنيف: {{ $delivery->category }}</p>
                            
                            <!-- عرض تفصيلي لكامل الشحنة -->
                            @if($delivery->items->count() > 0)
                                <div class="p-4 bg-white border border-slate-100 rounded-xl space-y-2">
                                    <p class="text-[10px] font-bold text-slate-400 flex items-center">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full ml-1.5"></span>
                                        سلة الأطعمة الفرعية المشمولة بالشحنة:
                                    </p>
                                    <div class="divide-y divide-slate-100">
                                        @foreach($delivery->items as $subItem)
                                            <div class="py-1.5 flex justify-between items-center text-xs">
                                                <span class="font-extrabold text-slate-700">{{ $subItem->title }}</span>
                                                <span class="text-emerald-600 font-bold">{{ $subItem->quantity }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="text-xs text-slate-600 space-y-2 pt-2 border-t border-slate-200/50">
                                <div class="flex items-start">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ml-2 mt-1 shrink-0 animate-pulse"></span>
                                    <p>
                                        <strong class="text-green-700">1. من المتبرع (الاستلام):</strong> 
                                        <span class="font-bold text-slate-800">{{ $delivery->user?->profile?->organization_name ?? $delivery->user?->name }}</span> - العنوان: {{ $delivery->address }}
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $delivery->latitude ?? 31.5000 }},{{ $delivery->longitude ?? 34.4667 }}" target="_blank" class="text-emerald-600 hover:text-emerald-800 font-bold mr-2 inline-flex items-center">
                                            🗺️ تتبع الاتجاهات
                                        </a>
                                    </p>
                                </div>
                                <div class="flex items-start">
                                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 ml-2 mt-1 shrink-0"></span>
                                    <p>
                                        <strong class="text-indigo-700">2. إلى (الجمعية):</strong> 
                                        <span class="font-bold text-slate-800">{{ $delivery->receiver?->profile?->organization_name ?? $delivery->receiver?->name }}</span> - العنوان: {{ $delivery->receiver?->profile?->address ?? 'عنوان الجمعية غير متوفر' }}
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ $delivery->receiver?->profile?->latitude ?? 31.5000 }},{{ $delivery->receiver?->profile?->longitude ?? 34.4667 }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-bold mr-2 inline-flex items-center">
                                            🗺️ تتبع الاتجاهات
                                        </a>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- ميزة المحادثة الفورية بـ Alpine.js للمندوب -->
                            <div x-data="{
                                chatOpen: false,
                                newMessage: '',
                                chatMessages: [],
                                fetchMessages() {
                                    if (!this.chatOpen) return;
                                    fetch('/listings/{{ $delivery->id }}/messages')
                                        .then(response => response.json())
                                        .then(data => {
                                            this.chatMessages = data;
                                            this.$nextTick(() => {
                                                var chatArea = document.getElementById('chat-area-{{ $delivery->id }}');
                                                if (chatArea) chatArea.scrollTop = chatArea.scrollHeight;
                                            });
                                        });
                                },
                                sendMessage() {
                                    if (this.newMessage.trim() === '') return;
                                    fetch('/listings/{{ $delivery->id }}/messages', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name=&quot;csrf-token&quot;]').getAttribute('content')
                                        },
                                        body: JSON.stringify({ message: this.newMessage })
                                    })
                                    .then(response => response.json())
                                    .then(msg => {
                                        this.newMessage = '';
                                        this.fetchMessages();
                                    });
                                }
                            }"
                            x-init="$watch('chatOpen', value => { if (value) { fetchMessages(); setInterval(() => fetchMessages(), 3500); } })"
                            class="border-t border-slate-200/60 pt-4"
                            >
                                <button type="button" @click="chatOpen = !chatOpen" class="w-full flex justify-between items-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-all">
                                    <span class="flex items-center">💬 فتح غرفة التنسيق الميداني والدردشة الثلاثية المشتركة</span>
                                    <span x-text="chatOpen ? '▲ إغلاق' : '▼ فتح'"></span>
                                </button>

                                <div x-show="chatOpen" x-transition class="mt-4 border border-slate-200 rounded-2xl p-4 bg-white space-y-4" style="display: none;">
                                    <div class="p-3 bg-emerald-50/50 rounded-xl border border-emerald-100 flex flex-wrap gap-4 text-[10px] font-bold text-slate-500">
                                        <span class="text-emerald-700">🏨 المتبرع: {{ $delivery->user?->profile?->organization_name ?? $delivery->user?->name }}</span>
                                        <span class="text-blue-700">🕌 الجمعية: {{ $delivery->receiver?->profile?->organization_name ?? $delivery->receiver?->name }}</span>
                                        <span class="text-indigo-700">🚚 المندوب (أنتم)</span>
                                    </div>

                                    <div id="chat-area-{{ $delivery->id }}" class="max-h-48 overflow-y-auto space-y-3 p-1 flex flex-col scroll-smooth">
                                        <template x-for="msg in chatMessages" :key="msg.id">
                                            <div :class="msg.is_me ? 'self-start text-right' : 'self-end text-left'" class="max-w-[75%] space-y-0.5">
                                                <p class="text-[9px] text-slate-400 font-bold" x-text="msg.user_name"></p>
                                                <div :class="msg.is_me ? 'bg-emerald-600 text-white rounded-br-none' : 'bg-slate-100 text-slate-800 rounded-bl-none'" class="px-3.5 py-2 rounded-2xl text-xs font-semibold leading-relaxed shadow-sm">
                                                    <span x-text="msg.message"></span>
                                                </div>
                                                <span class="text-[8px] text-slate-400 font-semibold block" x-text="msg.time"></span>
                                            </div>
                                        </template>
                                    </div>

                                    <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
                                        <input type="text" x-model="newMessage" @keydown.enter.prevent="sendMessage()" placeholder="اكتب رسالتك الميدانية للتنسيق مع المتبرع والجمعية..." class="flex-grow border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl text-xs py-2 px-3 bg-slate-50 font-bold">
                                        <button type="button" @click="sendMessage()" class="p-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl shadow-md transition-colors">
                                            <svg class="w-4 h-4 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- أزرار التوصيل ومطابقة كود الأمان -->
                        <div class="mt-4 md:mt-0 shrink-0">
                            @if($delivery->status === 'reserved')
                                <form method="POST" action="{{ route('listings.pickup-delivery', $delivery->id) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-amber-600 hover:bg-amber-700">
                                        تأكيد استلام الشحنة من المتبرع
                                    </button>
                                </form>
                            @elseif($delivery->status === 'picked_up')
                                <form method="POST" action="{{ route('listings.complete-delivery', $delivery->id) }}" class="flex flex-col sm:flex-row items-center gap-3">
                                    @csrf
                                    <div>
                                        <input type="text" name="verification_code" required placeholder="أدخل رمز الاستلام (4 أرقام)" class="text-xs font-bold border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl py-2.5 px-4 w-48 text-center bg-white shadow-sm">
                                    </div>
                                    <button type="submit" class="inline-flex items-center px-4 py-2.5 border border-transparent text-xs font-bold rounded-xl shadow-md shadow-emerald-100 text-white bg-green-600 hover:bg-green-700">
                                        تأكيد تسليم الشحنة واكتمالها
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 2. طلبات التوصيل المتاحة بالمنصة -->
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-100 p-6">
        <h3 class="text-lg font-bold text-slate-900 mb-4">طلبات توصيل متاحة حالياً</h3>
        
        @php
            $availableDeliveries = \App\Models\Listing::with(['user.profile', 'receiver.profile', 'items'])
                ->where('status', 'reserved')
                ->whereNull('driver_id')
                ->orderBy('updated_at', 'desc')
                ->get();
        @endphp

        @if($availableDeliveries->isEmpty())
            <div class="text-center py-8 border border-dashed border-gray-200 rounded-lg">
                <p class="text-sm text-gray-500">لا توجد طلبات توصيل معلقة حالياً في المنصة.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($availableDeliveries as $delivery)
                    <div id="listing-{{ $delivery->id }}" class="listing-card-target border border-slate-100 rounded-2xl p-5 bg-slate-50/50 flex flex-col justify-between hover:shadow-md transition-all duration-300 scroll-mt-24">
                        <div>
                            <h4 class="text-md font-bold text-slate-900">{{ $delivery->title }}</h4>
                            <p class="text-xs text-slate-400 mt-1">📦 كمية الصنف الأول: {{ $delivery->quantity }} | 🕒 صالح حتى: {{ $delivery->expiry_time->format('Y-m-d H:i') }}</p>
                            
                            @if($delivery->items->count() > 1)
                                <div class="mt-4 p-4 bg-white border border-slate-200/50 rounded-2xl space-y-2">
                                    <p class="text-[10px] font-bold text-slate-400">📦 سلة الأطعمة المشمولة بداخل الشحنة:</p>
                                    <div class="divide-y divide-slate-100">
                                        @foreach($delivery->items as $subItem)
                                            <div class="py-1.5 flex justify-between items-center text-xs">
                                                <span class="font-extrabold text-slate-700">{{ $subItem->title }}</span>
                                                <span class="text-emerald-600 font-bold">{{ $subItem->quantity }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mt-4 space-y-2 text-xs text-slate-600 border-t border-slate-200/60 pt-3">
                                <p>
                                    <strong>📍 نقطة الاستلام:</strong> 
                                    {{ $delivery->user?->profile?->organization_name ?? $delivery->user?->name }} ({{ $delivery->address }})
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $delivery->latitude ?? 31.5000 }},{{ $delivery->longitude ?? 34.4667 }}" target="_blank" class="text-emerald-600 hover:text-emerald-800 font-bold mr-1.5">🗺️ معاينة الاستلام</a>
                                </p>
                                <p>
                                    <strong>🏁 نقطة التسليم:</strong> 
                                    {{ $delivery->receiver?->profile?->organization_name ?? $delivery->receiver?->name }} ({{ $delivery->receiver?->profile?->address ?? 'مقر الجمعية' }})
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $delivery->receiver?->profile?->latitude ?? 31.5000 }},{{ $delivery->receiver?->profile?->longitude ?? 34.4667 }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-bold mr-1.5">🗺️ معاينة التسليم</a>
                                </p>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-200 flex justify-end">
                            @if(Auth::user()->status === 'active')
                                <form method="POST" action="{{ route('listings.accept-delivery', $delivery->id) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-xs font-bold rounded-xl shadow-md shadow-indigo-100 text-white bg-indigo-600 hover:bg-indigo-700">
                                        قبول مهمة التوصيل
                                    </button>
                                </form>
                            @else
                                <button disabled class="inline-flex items-center px-4 py-2 border border-transparent text-xs font-bold rounded-xl text-white bg-slate-200 cursor-not-allowed">
                                    قبول مهمة التوصيل (الحساب غير موثق)
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 3. سجل عمليات التوصيل المنجزة (مجهز بنظام التقييم الفاخر لتقييم المتبرعين!) -->
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-slate-100 p-6" x-data="{ openRateModal: false, activeListingId: null, rateeDonorId: null, donorName: '' }">
        <h3 class="text-lg font-bold text-slate-900 mb-4">سجل العمليات التي قمت بتوصيلها بنجاح</h3>
        
        @php
            $myCompletedDeliveries = \App\Models\Listing::with(['user.profile', 'receiver.profile', 'items'])
                ->where('driver_id', Auth::user()->id)
                ->where('status', 'completed')
                ->orderBy('updated_at', 'desc')
                ->get();
        @endphp

        @if($myCompletedDeliveries->isEmpty())
            <p class="text-sm text-slate-400">لا توجد عمليات توصيل منجزة ومسجلة باسمك بعد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-right">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500">اسم الوجبة الشحنة</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500">من (المتبرع)</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500">إلى (الجمعية)</th>
                            {{-- <th class="px-6 py-4 text-xs font-bold text-slate-500">الأصناف الموصلة</th> --}}
                            <th class="px-6 py-4 text-xs font-bold text-slate-500">وقت التوصيل الفعلي</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500">الحالة والموثوقية</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @foreach($myCompletedDeliveries as $delivery)
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-800">{{ $delivery->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $delivery->user?->profile?->organization_name ?? $delivery->user?->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $delivery->receiver?->profile?->organization_name ?? $delivery->receiver?->name }}</td>
                                
                                {{-- <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500 space-y-1 font-semibold">
                                    @foreach($delivery->items as $subItem)
                                        <p>📍 {{ $subItem->title }} ({{ $subItem->quantity }})</p>
                                    @endforeach
                                </td> --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-400 font-medium">{{ $delivery->updated_at->format('Y-m-d H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-bold flex items-center space-x-2 space-x-reverse h-full pt-6">
                                    <span class="px-2.5 py-1 inline-flex rounded-full bg-green-50 text-green-700 border border-green-200">مكتمل ومسلّم</span>
                                    
                                    <!-- زر التقييم التفاعلي لتقييم المتبرع من قِبل المندوب -->
                                    <button type="button" @click="activeListingId = {{ $delivery->id }}; rateeDonorId = {{ $delivery->user_id }}; donorName = '{{ $delivery->user?->profile?->organization_name ?? $delivery->user?->name }}'; openRateModal = true" class="inline-flex items-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition-colors focus:outline-none">
                                        ⭐ تقييم المتبرع
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- =========================================================
             مودال التقييم الذهبي للمندوب لتقييم المتبرع بـ Alpine.js [6]
        ========================================================== -->
        <div x-show="openRateModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
            <div class="bg-white rounded-3xl max-w-md w-full border border-slate-100 p-8 shadow-2xl relative text-right space-y-6">
                
                <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                    <h4 class="text-md font-bold text-slate-900 flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ml-2 animate-pulse"></span>
                        ⭐ تقييم سرعة وتجهيز المتبرع للشحنة
                    </h4>
                    <button type="button" @click="openRateModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg focus:outline-none">✕</button>
                </div>

                <!-- تم تثبيت مسار التوجيه للرابط الثابت هنا بنجاح لمنع الـ MethodNotAllowed [8] -->
                <form method="POST" action="{{ route('listings.rate') }}" class="space-y-6">
                    @csrf
                    
                    <!-- حقل التعريف المخفي والمربوط بـ Alpine [8] -->
                    <input type="hidden" name="listing_id" :value="activeListingId">

                    <div class="space-y-3" x-data="{ stars: 0 }">
                        <label class="text-xs font-bold text-slate-700 block">تقييم سرعة تجهيز وحسن معاملة المتبرع (<span x-text="donorName"></span>)</label>
                        <div class="flex justify-center space-x-2 space-x-reverse pt-1">
                            <template x-for="i in 5">
                                <button type="button" @click="stars = i; $refs.ratingInput.value = i" class="focus:outline-none transition-transform hover:scale-115">
                                    <svg :class="stars >= i ? 'text-amber-400 fill-current' : 'text-slate-200'" class="w-8 h-8 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.364 1.25 1.118 1.836l-3.971 2.884a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.884a1 1 0 00-1.18 0l-3.97 2.884c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118L2.05 11.127c-.246-.586.157-1.836 1.118-1.836h4.907a1 1 0 00.95-.69l1.519-4.674z" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <input type="hidden" x-ref="ratingInput" name="ratings[0][rating]" required>
                        <!-- تم تعديل الرمز المزدوج هنا ليعمل بنجاح [6] -->
                        <input type="hidden" name="ratings[0][ratee_id]" :value="rateeDonorId">
                        <input type="hidden" name="ratings[0][type]" value="donor_by_driver">

                        <div>
                            <textarea name="ratings[0][comment]" rows="3" class="block w-full border-slate-200 rounded-xl text-xs" placeholder="اكتب مراجعتك حول سرعة الاستلام وتجهيز الطعام (اختياري)..."></textarea>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-md shadow-amber-100 transition-all">
                            ✓ إرسال التقييم
                        </button>
                        <button type="button" @click="openRateModal = false" class="text-xs font-bold text-slate-500 hover:text-slate-800">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>