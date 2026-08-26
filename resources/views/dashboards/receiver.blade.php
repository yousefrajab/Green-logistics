<!-- استدعاء مكتبة الخرائط العالمية المفتوحة Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<div class="space-y-6" dir="rtl">
    
    <!-- عرض الإشعارات -->
    @if(session('success'))
        <div class="bg-terracotta-50 border-r-4 border-terracotta-500 p-4 rounded-xl shadow-sm">
            <p class="text-sm font-semibold text-terracotta-700">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border-r-4 border-rose-500 p-4 rounded-xl shadow-sm">
            <p class="text-sm font-semibold text-rose-800">{{ session('error') }}</p>
        </div>
    @endif

    <!-- 1. قسم تتبع الشحنات الحالية -->
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-cream-200 p-6">
        <h3 class="text-lg font-bold text-charcoal mb-6">تتبع شحناتنا الحالية ومتابعة وصولها</h3>
        
        @php
            $myReservedListings = \App\Models\Listing::with(['user.profile', 'driver.profile', 'items'])
                ->where('receiver_id', Auth::user()->id)
                ->whereIn('status', ['reserved', 'picked_up'])
                ->get();
        @endphp

        @if($myReservedListings->isEmpty())
            <p class="text-sm text-gray-500">ليس لديكم أي وجبات محجوزة حالياً بانتظار الاستلام.</p>
        @else
            <div class="grid grid-cols-1 gap-6">
                @foreach($myReservedListings as $listing)
                    
                    <div 
                        x-data="{ 
                            status: '{{ $listing->status }}',
                            driverId: '{{ $listing->driver_id }}',
                            driverName: '{{ $listing->driver?->name }}',
                            driverPhone: '{{ $listing->driver?->profile?->phone }}',
                            checkStatus() {
                                fetch('/api/listings/{{ $listing->id }}/status')
                                    .then(response => response.json())
                                    .then(data => {
                                        if (data.status === 'completed') {
                                            window.location.reload();
                                        }
                                        this.status = data.status;
                                        this.driverId = data.driver_id;
                                        this.driverName = data.driver_name;
                                        this.driverPhone = data.driver_phone;
                                    });
                            }
                        }"
                        x-init="setInterval(() => checkStatus(), 4000)"
                        class="border border-cream-200 rounded-2xl p-6 bg-cream-100/40 space-y-6"
                    >
                        
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center pb-4 border-b border-cream-300/60">
                            <div>
                                <h4 class="text-md font-extrabold text-charcoal">{{ $listing->title }}</h4>
                                <p class="text-xs text-charcoal-soft mt-1">الجهة المتبرعة: {{ $listing->user?->profile?->organization_name ?? $listing->user?->name }} | مكان الاستلام: {{ $listing->address }}</p>
                            </div>
                            
                            <div class="mt-4 md:mt-0">
                                <form method="POST" action="{{ route('listings.cancel', $listing->id) }}" onsubmit="return confirm('هل تريد إلغاء حجز هذه الوجبة وإعادة إتاحتها لجمعيات أخرى؟');">
                                    @csrf
                                    <button type="submit" class="text-xs font-bold text-rose-500 hover:bg-rose-50 px-3 py-1.5 rounded-lg border border-rose-100 transition-all">
                                        إلغاء وحذف الحجز
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- معلومات المندوب -->
                        <div>
                            <div x-show="driverId" x-transition class="flex items-center justify-between p-4 bg-white border border-cream-200 rounded-xl" style="display: none;">
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                                        🚚
                                    </div>
                                    <div>
                                        <p class="text-xs text-charcoal-soft font-bold">المندوب المكلف بالتوصيل</p>
                                        <p class="text-sm font-extrabold text-charcoal mt-0.5" x-text="driverName"></p>
                                    </div>
                                </div>
                                <div class="text-left">
                                    <a :href="'tel:' + driverPhone" class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs rounded-lg transition-colors">
                                        📞 اتصال: <span x-text="driverPhone"></span>
                                    </a>
                                </div>
                            </div>

                            <div x-show="!driverId" x-transition class="flex items-center space-x-3 space-x-reverse p-4 bg-white border border-cream-200 rounded-xl">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-sm animate-pulse">
                                    ⏳
                                </div>
                                <div>
                                    <p class="text-sm font-extrabold text-amber-700">بانتظار مندوب توصيل ليقبل الطلب</p>
                                    <p class="text-xs text-charcoal-soft mt-0.5">سيظهر اسم المندوب وهاتفه هنا فور قبوله للمهمة اللوجستية.</p>
                                </div>
                            </div>
                        </div>

                        <!-- سلة الأطعمة الفرعية المشمولة بالشحنة -->
                        @if($listing->items->count() > 0)
                            <div class="p-4 bg-white border border-cream-200 rounded-2xl space-y-3">
                                <p class="text-xs font-bold text-charcoal-soft flex items-center">
                                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 ml-1.5 animate-pulse"></span>
                                    سلة الأطعمة الفرعية المشمولة بالشحنة ({{ $listing->items->count() }} أصناف):
                                </p>
                                <div class="divide-y divide-cream-200">
                                    @foreach($listing->items as $subItem)
                                        <div class="py-2.5 flex justify-between items-center text-xs">
                                            <div class="space-y-0.5">
                                                <span class="font-extrabold text-charcoal block">{{ $subItem->title }}</span>
                                                <span class="text-[9px] text-charcoal-soft font-bold">التصنيف: 
                                                    @if($subItem->category === 'cooked') مطبوخ
                                                    @elseif($subItem->category === 'dry') جاف ومعلب
                                                    @elseif($subItem->category === 'fresh') طازج
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="text-left space-y-0.5 font-semibold">
                                                <span class="text-terracotta-500 block">{{ $subItem->quantity }}</span>
                                                <span class="text-[9px] text-charcoal-soft block">صالح لغاية: {{ $subItem->expiry_time->format('Y-m-d H:i') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- الخط الزمني -->
                        <div class="relative py-6">
                            <div class="absolute left-4 right-4 top-1/2 -translate-y-1/2 h-1 bg-cream-200 rounded-full z-0"></div>
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 h-1 bg-terracotta-500 rounded-full transition-all duration-700 z-0" 
                                 :style="'width: ' + (status === 'reserved' && !driverId ? '15%' : (status === 'reserved' && driverId ? '50%' : '100%')) + '; right: 1rem;'"></div>

                            <div class="relative z-10 flex justify-between items-center text-center">
                                <div class="flex flex-col items-center space-y-2">
                                    <div class="w-8 h-8 rounded-full bg-terracotta-500 text-white flex items-center justify-center font-bold text-xs shadow-md shadow-terracotta-100">✓</div>
                                    <span class="text-[10px] font-bold text-charcoal">تم تأكيد الحجز</span>
                                </div>

                                <div class="flex flex-col items-center space-y-2">
                                    <div class="w-8 h-8 rounded-full transition-all duration-500 flex items-center justify-center font-bold text-xs shadow-md"
                                         :class="driverId ? 'bg-terracotta-500 text-white shadow-terracotta-100' : 'bg-amber-500 text-white animate-pulse'">
                                        <span x-text="driverId ? '✓' : '2'"></span>
                                    </div>
                                    <span class="text-[10px] font-bold" :class="driverId ? 'text-charcoal' : 'text-amber-600'">
                                        <span x-text="driverId ? 'المندوب جاهز للاستلام' : 'بانتظار قبول السائق'"></span>
                                    </span>
                                </div>

                                <div class="flex flex-col items-center space-y-2">
                                    <div class="w-10 h-10 rounded-full transition-all duration-500 flex items-center justify-center font-bold text-xs shadow-md"
                                         :class="status === 'picked_up' ? 'bg-indigo-600 text-white animate-bounce' : 'bg-slate-200 text-charcoal-soft'">
                                        <span>🚚</span>
                                    </div>
                                    <span class="text-[10px] font-bold" :class="status === 'picked_up' ? 'text-indigo-600' : 'text-charcoal-soft'">
                                        <span x-text="status === 'picked_up' ? 'المندوب في طريقه إليك الآن!' : 'قيد التوصيل للجمعية'"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- كود الأمان لتوثيق التسليم للمندوب -->
                        <div x-show="status === 'picked_up'" x-transition class="mt-4 p-4 bg-terracotta-50 border border-terracotta-100 rounded-2xl text-center space-y-1" style="display: none;">
                            <p class="text-xs text-terracotta-700 font-bold">🔐 رمز تأكيد تسليم الشحنة للمندوب</p>
                            <p class="text-3xl font-black text-terracotta-500 tracking-widest">{{ $listing->verification_code }}</p>
                            <p class="text-[9px] text-terracotta-500 font-semibold">يرجى تزويد المندوب بهذا الرمز عند وصوله وتسليمكم الوجبات ليتمكن من إنهاء مهمة التوصيل بنجاح.</p>
                        </div>

                        <!-- ميزة المحادثة الفورية بـ Alpine.js للجمعية مع المندوب والمتبرع تلقائياً -->
                        <div x-show="driverId" x-data="{
                            chatOpen: false,
                            newMessage: '',
                            chatMessages: [],
                            fetchMessages() {
                                if (!this.chatOpen) return;
                                fetch('/listings/{{ $listing->id }}/messages')
                                    .then(response => response.json())
                                    .then(data => {
                                        this.chatMessages = data;
                                        this.$nextTick(() => {
                                            var chatArea = document.getElementById('chat-area-{{ $listing->id }}');
                                            if (chatArea) chatArea.scrollTop = chatArea.scrollHeight;
                                        });
                                    });
                            },
                            sendMessage() {
                                if (this.newMessage.trim() === '') return;
                                fetch('/listings/{{ $listing->id }}/messages', {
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
                        class="border-t border-cream-300/60 pt-4"
                        >
                            <button type="button" @click="chatOpen = !chatOpen" class="w-full flex justify-between items-center px-4 py-2.5 bg-cream-200 hover:bg-slate-200 text-charcoal text-xs font-bold rounded-xl transition-all">
                                <span class="flex items-center">💬 فتح غرفة التنسيق الميداني والدردشة الثلاثية المشتركة</span>
                                <span x-text="chatOpen ? '▲ إغلاق' : '▼ فتح'"></span>
                            </button>

                            <div x-show="chatOpen" x-transition class="mt-4 border border-cream-300 rounded-2xl p-4 bg-white space-y-4" style="display: none;">
                                <div class="p-3 bg-terracotta-50/50 rounded-xl border border-terracotta-100 flex flex-wrap gap-4 text-[10px] font-bold text-charcoal-muted">
                                    <span class="text-terracotta-700">🏨 المتبرع: {{ $listing->user?->profile?->organization_name ?? $listing->user?->name }}</span>
                                    <span class="text-blue-700">🕌 الجمعية (أنتم)</span>
                                    <span class="text-indigo-700">🚚 المندوب: <span x-text="driverName"></span></span>
                                </div>

                                <div id="chat-area-{{ $listing->id }}" class="max-h-48 overflow-y-auto space-y-3 p-1 flex flex-col scroll-smooth">
                                    <template x-for="msg in chatMessages" :key="msg.id">
                                        <div :class="msg.is_me ? 'self-start text-right' : 'self-end text-left'" class="max-w-[75%] space-y-0.5">
                                            <p class="text-[9px] text-charcoal-soft font-bold" x-text="msg.user_name"></p>
                                            <div :class="msg.is_me ? 'bg-terracotta-500 text-white rounded-br-none' : 'bg-cream-200 text-charcoal rounded-bl-none'" class="px-3.5 py-2 rounded-2xl text-xs font-semibold leading-relaxed shadow-sm">
                                                <span x-text="msg.message"></span>
                                            </div>
                                            <span class="text-[8px] text-charcoal-soft font-semibold block" x-text="msg.time"></span>
                                        </div>
                                    </template>
                                </div>

                                <div class="flex items-center gap-2 pt-3 border-t border-cream-200">
                                    <input type="text" x-model="newMessage" @keydown.enter.prevent="sendMessage()" placeholder="اكتب رسالتك الميدانية للتنسيق مع المتبرع والسائق..." class="flex-grow border-cream-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-xl text-xs py-2 px-3 bg-cream-100 font-bold">
                                    <button type="button" @click="sendMessage()" class="p-2 bg-terracotta-500 hover:bg-terracotta-700 text-white rounded-xl shadow-md transition-colors">
                                        <svg class="w-4 h-4 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 2. قسم تصفح وحجز الوجبات المتاحة حالياً -->
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-cream-200 p-6">
        <h3 class="text-lg font-bold text-charcoal mb-2">التبرعات وفائض الأطعمة المتاحة حالياً</h3>
        <p class="text-xs text-charcoal-soft mb-4">عرض جغرافي حي على الخريطة التفاعلية للوجبات المتاحة حالياً حول منطقتك وسهولة حجزها.</p>

        @php
            $availableListings = \App\Models\Listing::with(['user.profile', 'items'])
                ->where('status', 'available')
                ->orderBy('created_at', 'desc')
                ->get();
        @endphp

        <!-- حاوية الخريطة اللوجستية المدمجة -->
        @if(!$availableListings->isEmpty())
            <div id="map" style="height: 320px; min-height: 320px; width: 100%;" class="rounded-2xl border border-cream-200 shadow-sm z-10 mb-6 relative"></div>
        @endif

        @if($availableListings->isEmpty())
            <div class="text-center py-12 border-2 border-dashed border-cream-300 rounded-2xl">
                <h3 class="mt-2 text-sm font-bold text-charcoal">لا يوجد فائض أطعمة متاح في هذه اللحظة</h3>
                <p class="mt-1 text-sm text-gray-500">سيتم تحديث هذه القائمة تلقائياً فور قيام أي متبرع بنشر فائض طعام جديد.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($availableListings as $availableListing)
                    <div id="listing-{{ $availableListing->id }}" class="listing-card-target border border-cream-200 rounded-2xl p-5 bg-gray-50 hover:shadow-md transition-all duration-300 flex flex-col justify-between scroll-mt-24">
                        <div class="space-y-3">
                            <div class="flex justify-between items-start">
                                <h4 class="text-md font-bold text-charcoal">{{ $availableListing->title }}</h4>
                                <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full bg-green-100 text-green-800 border border-green-200">متاح للاستلام</span>
                            </div>
                            
                            <!-- شارة الملاءمة اللوجستية الذكية المحسوبة ديناميكياً بـ GPS -->
                            @php
                                $matchScore = $availableListing->calculateMatchScore(Auth::user());
                            @endphp
                            <div class="mt-1.5 flex items-center">
                                <span class="px-2 py-0.5 text-[9px] font-extrabold rounded-md flex items-center
                                    @if($matchScore >= 85) bg-terracotta-50 text-terracotta-700 border border-terracotta-200
                                    @elseif($matchScore >= 60) bg-amber-50 text-amber-700 border border-amber-200
                                    @else bg-cream-200 text-charcoal-muted border border-cream-300 @endif animate-pulse"
                                >
                                    🪄 ملاءمة لوجستية ذكية: {{ $matchScore }}% 
                                    @if($matchScore >= 85) (أولوية إنقاذ قصوى لقرب المسافة)
                                    @elseif($matchScore >= 60) (مناسب للاستلام والإنقاذ)
                                    @else (مستقر جغرافياً وزمنياً) @endif
                                </span>
                            </div>

                            <p class="text-xs text-charcoal-soft mt-1">الجهة المتبرعة: {{ $availableListing->user?->profile?->organization_name ?? $availableListing->user?->name }}</p>
                            <p class="text-sm text-gray-700 mt-3 whitespace-pre-line leading-relaxed">{{ $availableListing->description ?? 'لا يوجد وصف إضافي.' }}</p>
                            
                            <!-- [تكامل سلة الأغذية]: عرض تفاصيل السلة الكاملة للجمعية قبل حجزها! -->
                            @if($availableListing->items->count() > 1)
                                <div class="mt-4 p-4 bg-white border border-cream-300/50 rounded-2xl space-y-2">
                                    <p class="text-[10px] font-bold text-charcoal-soft">📦 سلة الأطعمة المتاحة بداخل الشحنة:</p>
                                    <div class="divide-y divide-cream-200">
                                        @foreach($availableListing->items as $subItem)
                                            <div class="py-1.5 flex justify-between items-center text-xs">
                                                <span class="font-extrabold text-charcoal">{{ $subItem->title }}</span>
                                                <span class="text-terracotta-500 font-bold">{{ $subItem->quantity }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mt-4 space-y-2 text-xs text-charcoal-muted">
                                <div class="flex items-center">🕒 صالح حتى: {{ $availableListing->expiry_time->format('Y-m-d H:i') }} ({{ $availableListing->expiry_time->diffForHumans() }})</div>
                                <div class="flex items-center">📍 عنوان التواجد: {{ $availableListing->address }}</div>
                            </div>
                        </div>

                        <!-- أزرار الإجراءات وحجز الوجبة مع محدد الموقع التفاعلي ثنائي الاتجاه -->
                        <div class="mt-5 pt-4 border-t border-cream-300 flex justify-between items-center">
                            <button type="button" 
                                    onclick="focusOnMapListing({{ $availableListing->id }}, {{ $availableListing->latitude ?? 31.5000 }}, {{ $availableListing->longitude ?? 34.4667 }})" 
                                    class="inline-flex items-center text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors"
                            >
                                🗺️ تحديد على الخريطة
                            </button>

                            @if(Auth::user()->status === 'active')
                                <form method="POST" action="{{ route('listings.reserve', $availableListing->id) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-xs font-bold rounded-xl shadow-md shadow-terracotta-100 text-white bg-terracotta-500 hover:bg-terracotta-700 transition-colors">
                                        حجز وتنسيق الاستلام
                                    </button>
                                </form>
                            @else
                                <button disabled class="inline-flex items-center px-4 py-2 border border-transparent text-xs font-bold rounded-xl text-white bg-slate-200 cursor-not-allowed">
                                    حجز وتنسيق الاستلام (الحساب غير موثق)
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 3. سجل المواد والوجبات المستلمة سابقاً -->
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-cream-200 p-6" x-data="{ openRateModal: false, activeListingId: null, rateeDonorId: null, rateeDriverId: null, driverName: '' }">
        <h3 class="text-lg font-bold text-charcoal mb-4">سجل الوجبات والمواد المستلمة سابقاً</h3>
        
        @php
            $myCompletedListings = \App\Models\Listing::with(['user.profile', 'driver.profile', 'items'])
                ->where('receiver_id', Auth::user()->id)
                ->where('status', 'completed')
                ->orderBy('updated_at', 'desc')
                ->get();
        @endphp

        @if($myCompletedListings->isEmpty())
            <p class="text-sm text-charcoal-soft">لا توجد عمليات استلام مكتملة وموثقة في سجلكم بعد.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-cream-200 text-right">
                    <thead class="bg-cream-100/50">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-charcoal-muted">الوجبة الشحنة</th>
                            <th class="px-6 py-4 text-xs font-bold text-charcoal-muted">الجهة المتبرعة والمندوب</th>
                            <th class="px-6 py-4 text-xs font-bold text-charcoal-muted">الأصناف الموفرة</th>
                            <th class="px-6 py-4 text-xs font-bold text-charcoal-muted">تاريخ الاستلام الفعلي</th>
                            <th class="px-6 py-4 text-xs font-bold text-charcoal-muted">الحالة</th>
                            <th class="px-6 py-4 text-xs font-bold text-charcoal-muted">الإيصال والتوثيق</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-cream-200">
                        @foreach($myCompletedListings as $completedListing)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-charcoal">{{ $completedListing->title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-medium">
                                    <div class="font-bold text-charcoal">{{ $completedListing->user?->profile?->organization_name ?? $completedListing->user?->name }}</div>
                                    @if($completedListing->driver_id)
                                        <div class="text-[11px] text-indigo-600 font-bold mt-1.5 flex items-center">
                                            🚚 المندوب: {{ $completedListing->driver?->name }} (هاتف: {{ $completedListing->driver?->profile?->phone ?? 'غير متوفر' }})
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-charcoal-muted space-y-1 font-semibold">
                                    @foreach($completedListing->items as $subItem)
                                        <p>📍 {{ $subItem->title }} ({{ $subItem->quantity }})</p>
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-charcoal-soft font-medium">{{ $completedListing->updated_at->format('Y-m-d H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 inline-flex text-[10px] leading-5 font-bold rounded-full bg-blue-50 text-blue-700 border border-blue-200">تم التسليم بنجاح</span>
                                </td>
                                
                                <!-- أزرار الإجراءات للجمعية -->
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-bold flex items-center space-x-2 space-x-reverse h-full pt-6">
                                    <a href="{{ route('listings.receipt', $completedListing->id) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-cream-200 hover:bg-slate-200 text-charcoal rounded-lg transition-colors">
                                        📋 إيصال الاستلام
                                    </a>

                                    <button type="button" @click="activeListingId = {{ $completedListing->id }}; rateeDonorId = {{ $completedListing->user_id }}; rateeDriverId = {{ $completedListing->driver_id ?? 'null' }}; driverName = '{{ $completedListing->driver?->name ?? '' }}'; openRateModal = true" class="inline-flex items-center px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition-colors focus:outline-none">
                                        ⭐ تقييم التجربة
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- =========================================================
             مودال التقييم الذهبي التفاعلي للجمعية الخيرية بـ Alpine.js
        ========================================================== -->
        <div x-show="openRateModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
            <div class="bg-white rounded-3xl max-w-md w-full border border-cream-200 p-8 shadow-2xl relative text-right space-y-6">
                
                <div class="flex justify-between items-center pb-4 border-b border-cream-200">
                    <h4 class="text-md font-bold text-charcoal flex items-center">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ml-2 animate-pulse"></span>
                        ⭐ تقييم تجربة الاستلام والتوصيل
                    </h4>
                    <button type="button" @click="openRateModal = false" class="text-charcoal-soft hover:text-charcoal-muted font-bold text-lg focus:outline-none">✕</button>
                </div>

                <!-- [تأكيد التعديل الفني]: النموذج يرسل للرابط الثابت مع الـ Hidden Input لتمرير قيم Alpine بنجاح! [8] -->
                <form method="POST" action="{{ route('listings.rate') }}" class="space-y-6">
                    @csrf
                    
                    <!-- حقل تعريف المعاملة المخفي والمربوط بـ Alpine [8] -->
                    <input type="hidden" name="listing_id" :value="activeListingId">

                    <!-- 1. تقييم الجهة المتبرعة (المرسل) -->
                    <div class="space-y-3" x-data="{ donorStars: 0 }">
                        <label class="text-xs font-bold text-charcoal block">1. تقييم جودة وتغليف الطعام (الجهة المتبرعة)</label>
                        <div class="flex justify-center space-x-2 space-x-reverse pt-1">
                            <template x-for="i in 5">
                                <button type="button" @click="donorStars = i; $refs.donorInput.value = i" class="focus:outline-none transition-transform hover:scale-115">
                                    <svg :class="donorStars >= i ? 'text-amber-400 fill-current' : 'text-slate-200'" class="w-8 h-8 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.364 1.25 1.118 1.836l-3.971 2.884a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.884a1 1 0 00-1.18 0l-3.97 2.884c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118L2.05 11.127c-.246-.586.157-1.836 1.118-1.836h4.907a1 1 0 00.95-.69l1.519-4.674z" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <input type="hidden" x-ref="donorInput" name="ratings[0][rating]" required>
                        <!-- تم تعديل الرمز المزدوج هنا ليعمل بنجاح [6] -->
                        <input type="hidden" name="ratings[0][ratee_id]" :value="rateeDonorId">
                        <input type="hidden" name="ratings[0][type]" value="donor_by_receiver">

                        <div>
                            <textarea name="ratings[0][comment]" rows="2" class="block w-full border-cream-300 rounded-xl text-xs" placeholder="اكتب مراجعتك حول جودة وتغليف الطعام (اختياري)..."></textarea>
                        </div>
                    </div>

                    <!-- 2. تقييم المندوب (يظهر فقط إذا كان هناك سائق مكلف بالطلب) -->
                    <div class="space-y-3 pt-4 border-t border-cream-200" x-show="rateeDriverId" x-data="{ driverStars: 0 }" style="display: none;">
                        <label class="text-xs font-bold text-charcoal block">2. تقييم سرعة وتعامل المندوب (<span x-text="driverName"></span>)</label>
                        <div class="flex justify-center space-x-2 space-x-reverse pt-1">
                            <template x-for="i in 5">
                                <button type="button" @click="driverStars = i; $refs.driverInput.value = i" class="focus:outline-none transition-transform hover:scale-115">
                                    <svg :class="driverStars >= i ? 'text-amber-400 fill-current' : 'text-slate-200'" class="w-8 h-8 transition-colors duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.364 1.25 1.118 1.836l-3.971 2.884a1 1 0 00-.364 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.971-2.884a1 1 0 00-1.18 0l-3.97 2.884c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.364-1.118L2.05 11.127c-.246-.586.157-1.836 1.118-1.836h4.907a1 1 0 00.95-.69l1.519-4.674z" />
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <input type="hidden" x-ref="driverInput" name="ratings[1][rating]" required>
                        <!-- تم تعديل الرمز المزدوج هنا ليعمل بنجاح [6] -->
                        <input type="hidden" name="ratings[1][ratee_id]" :value="rateeDriverId">
                        <input type="hidden" name="ratings[1][type]" value="driver_by_receiver">

                        <div>
                            <textarea name="ratings[1][comment]" rows="2" class="block w-full border-cream-300 rounded-xl text-xs" placeholder="اكتب مراجعتك حول سرعة وأدب المندوب (اختياري)..."></textarea>
                        </div>
                    </div>

                    <div class="flex justify-between items-center pt-4 border-t border-cream-200">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-md shadow-amber-100 transition-all">
                            ✓ إرسال التقييمات
                        </button>
                        <button type="button" @click="openRateModal = false" class="text-xs font-bold text-charcoal-muted hover:text-charcoal">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</div>

<!-- كود جافا سكريبت لتشغيل الخريطة التفاعلية الحية وتنزيل نقاط الـ GPS -->
@if(!$availableListings->isEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var map = L.map('map').setView([31.5000, 34.4667], 12);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var mapMarkers = {};

        var listings = [
            @foreach($availableListings as $listing)
            {
                id: {{ $listing->id }},
                title: "{{ $listing->title }}",
                quantity: "{{ $listing->quantity }}",
                lat: {{ $listing->latitude ?? 31.5000 }},
                lng: {{ $listing->longitude ?? 34.4667 }},
                donor: "{{ $listing->user?->profile?->organization_name ?? $listing->user?->name }}"
            },
            @endforeach
        ];

        listings.forEach(function(listing) {
            var marker = L.marker([listing.lat, listing.lng]).addTo(map);
            mapMarkers[listing.id] = marker;

            var popupContent = `
                <div class="text-right space-y-1.5" dir="rtl" style="font-family: 'Cairo', sans-serif;">
                    <strong class="text-charcoal block text-xs font-bold">${listing.title}</strong>
                    <p class="text-[10px] text-charcoal-muted font-semibold m-0">الكمية: ${listing.quantity}</p>
                    <p class="text-[10px] text-terracotta-500 font-bold m-0">المتبرع: ${listing.donor}</p>
                    <a href="#listing-${listing.id}" class="text-[9px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline block mt-1.5">← تصفح الوجبة وحجزها الآن</a>
                </div>
            `;
            marker.bindPopup(popupContent);
        });

        window.focusOnMapListing = function(listingId, lat, lng) {
            document.getElementById('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
            map.setView([lat, lng], 14, { animate: true, duration: 1.5 });
            if (mapMarkers[listingId]) {
                setTimeout(function() {
                    mapMarkers[listingId].openPopup();
                }, 800);
            }
        };
    });
</script>
@endif