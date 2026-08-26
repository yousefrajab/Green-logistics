<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'جود') }}</title>

        <!-- Fonts: Almarai للعناوين (دفء وطابع إنساني) + Cairo للنصوص (وضوح في القراءة) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Almarai:wght@400;700;800&family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Cairo', sans-serif;
                background-color: #FBF6F0; /* هوية المائدة: خلفية كريمية دافئة */
            }
            h1, h2, h3, h4, .font-display {
                font-family: 'Almarai', 'Cairo', sans-serif;
            }
            .sidebar-bg {
                background: linear-gradient(180deg, #2A2118 0%, #1A140D 100%);
                border-left: 1px solid rgba(255,255,255,0.05);
            }
            /* تأثيرات الظل الناعم والعمق ثلاثي الأبعاد للبطاقات */
            .premium-card {
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                border: 1px solid rgba(233, 219, 200, 0.7);
                box-shadow: 0 4px 20px -2px rgba(42, 33, 24, 0.04), 0 2px 8px -1px rgba(42, 33, 24, 0.02);
            }
            .premium-card:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 30px -4px rgba(42, 33, 24, 0.08), 0 4px 12px -2px rgba(42, 33, 24, 0.03);
            }
            /* ترويسة زجاجية ملتصقة في الأعلى */
            .glass-header {
                position: sticky;
                top: 0;
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                background-color: rgba(251, 246, 240, 0.82);
                border-bottom: 1px solid rgba(233, 219, 200, 0.8);
            }
        </style>
    </head>
    <body class="antialiased text-charcoal">
        
        <!-- نطاق البيانات اللحظية والرسائل المعولمة على كامل المشروع -->
        <div class="min-h-screen flex flex-col md:flex-row" 
             x-data="{ 
                 open: false, 
                 unreadCount: {{ Auth::user()->unreadNotifications->count() }},
                 unreadMessagesCount: 0,
                 notifications: [],
                 fetchNotifications() {
                     fetch('{{ route('api.notifications.unread') }}')
                         .then(response => response.json())
                         .then(data => {
                             this.unreadCount = data.count;
                             this.unreadMessagesCount = data.unread_messages_count;
                             this.notifications = data.notifications;
                         })
                         .catch(error => console.error('Error fetching notifications:', error));
                 }
             }" 
             x-init="fetchNotifications(); setInterval(() => fetchNotifications(), 5000)"
        >

            <!-- =========================================================
                 RIGHT SIDEBAR - القائمة الجانبية الفاخرة والعصرية بالكامل
            ========================================================== -->
            <aside class="w-full md:w-64 sidebar-bg text-slate-300 flex flex-col justify-between p-6 shrink-0 relative z-30">
                <div class="space-y-8">
                    <!-- الشعار المتوهج لبراند جود -->
                    <div class="flex items-center space-x-3 space-x-reverse pb-6 border-b border-white/5">
                        <div class="p-2.5 bg-terracotta-500/15 rounded-xl text-terracotta-300 border border-terracotta-500/25 shadow-inner">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-display text-xl font-extrabold text-cream-100 leading-none tracking-wide">جود</h2>
                            <p class="text-[10px] text-honey-300 font-bold mt-1.5 uppercase">المنصة اللوجستية لحفظ النعمة</p>
                        </div>
                    </div>

                    <!-- روابط التنقل السريعة والثرية والمكتملة -->
                    <nav class="space-y-1.5">
                        <!-- 1. لوحة التحكم الرئيسية -->
                        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-xs font-bold rounded-xl transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-terracotta-500 text-white shadow-lg shadow-terracotta-950/20' : 'text-cream-300/70 hover:bg-white/5 hover:text-cream-100' }}">
                            <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                            </svg>
                            لوحة التحكم الرئيسية
                        </a>

                        <!-- 2. إضافة إعلان فائض (تظهر للمتبرع فقط) -->
                        @if(Auth::user()->role === 'donor' && Auth::user()->status === 'active')
                            <a href="{{ route('listings.create') }}" class="flex items-center px-4 py-3 text-xs font-bold rounded-xl transition-all duration-300 {{ request()->routeIs('listings.create') ? 'bg-terracotta-500 text-white shadow-lg shadow-terracotta-950/20' : 'text-cream-300/70 hover:bg-white/5 hover:text-cream-100' }}">
                                <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                إضافة إعلان فائض
                            </a>
                        @endif

                        <!-- 3. لوحة الصدارة -->
                        <a href="{{ route('leaderboard') }}" class="flex items-center px-4 py-3 text-xs font-bold rounded-xl transition-all duration-300 {{ request()->routeIs('leaderboard') ? 'bg-terracotta-500 text-white shadow-lg shadow-terracotta-950/20' : 'text-cream-300/70 hover:bg-white/5 hover:text-cream-100' }}">
                            <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            لوحة الصدارة
                        </a>

                        <!-- 4. مركز الرسائل الفورية الموحد (العداد الأحمر التفاعلي يعمل حياً وبثاً حياً!) -->
                        <a href="{{ route('chat.index') }}" class="flex items-center px-4 py-3 text-xs font-bold rounded-xl transition-all duration-300 {{ request()->routeIs('chat.index') ? 'bg-terracotta-500 text-white shadow-lg shadow-terracotta-950/20' : 'text-cream-300/70 hover:bg-white/5 hover:text-cream-100' }}">
                            <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span class="flex-grow text-right">مركز الرسائل الموحد</span>
                            <span x-show="unreadMessagesCount > 0" x-text="unreadMessagesCount" class="mr-auto bg-rose-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full animate-pulse" style="display: none;"></span>
                        </a>

                        <!-- 5. الإعدادات والملف الشخصي -->
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-xs font-bold rounded-xl transition-all duration-300 {{ request()->routeIs('profile.edit') ? 'bg-terracotta-500 text-white shadow-lg shadow-terracotta-950/20' : 'text-cream-300/70 hover:bg-white/5 hover:text-cream-100' }}">
                            <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            الإعدادات والملف الشخصي
                        </a>

                        <!-- 6. الدليل الإرشادي والمساعدة -->
                        <a href="{{ route('help') }}" class="flex items-center px-4 py-3 text-xs font-bold rounded-xl transition-all duration-300 {{ request()->routeIs('help') ? 'bg-terracotta-500 text-white shadow-lg shadow-terracotta-950/20' : 'text-cream-300/70 hover:bg-white/5 hover:text-cream-100' }}">
                            <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13" />
                            </svg>
                            الدليل ومستندات المساعدة
                        </a>
                    </nav>
                </div>

                <!-- ملف المستخدم وتسجيل الخروج في أسفل القائمة الجانبية -->
                <div class="pt-6 border-t border-white/5 flex flex-col space-y-4">
                    <a href="{{ route('profile.edit') }}" class="flex items-center space-x-3 space-x-reverse p-2 hover:bg-white/5 rounded-xl transition-all group">
                        @if(Auth::user()->profile?->avatar)
                            <img class="w-9 h-9 rounded-xl object-cover border border-terracotta-500/25 shadow-inner group-hover:scale-105 transition-transform" src="{{ asset('storage/' . Auth::user()->profile->avatar) }}" alt="{{ Auth::user()->name }}">
                        @else
                            <div class="w-9 h-9 rounded-xl bg-terracotta-500/15 text-terracotta-300 flex items-center justify-center font-bold text-sm border border-terracotta-500/25 group-hover:scale-105 transition-transform">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                        <div class="mr-3">
                            <p class="text-xs font-bold text-cream-100 leading-none group-hover:text-terracotta-300 transition-colors">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-cream-300/60 mt-1 truncate max-w-[120px]">{{ Auth::user()->email }}</p>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" id="logout-form" class="hidden">
                        @csrf
                    </form>
                    
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center px-4 py-2.5 text-xs font-bold text-rose-400 hover:bg-rose-50/10 rounded-xl transition-all">
                        <svg class="w-4 h-4 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        تسجيل الخروج
                    </a>
                </div>
            </aside>

            <!-- =========================================================
                 LEFT CONTENT AREA - ترويسة زجاجية شفافة ومساحة العمل
            ========================================================== -->
            <div class="flex-grow flex flex-col min-h-screen overflow-hidden">
                
                <!-- الترويسة العلوية الفخمة بالـ Glassmorphism الملتصق -->
                <header class="glass-header px-8 py-5 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0 z-20 shadow-sm shadow-slate-100/40">
                    <div>
                        @if (isset($header))
                            {{ $header }}
                        @else
                            <h2 class="font-display font-extrabold text-xl text-charcoal leading-tight">سلسلة حفظ النعمة اللوجستية</h2>
                        @endif
                    </div>

                    <!-- أزرار الإجراءات مع جرس الإشعارات وأوسمة الاستدامة الموروثة من النطاق العام -->
                    <div class="flex items-center space-x-4 space-x-reverse">

                        <!-- إظهار وسام الاستدامة البيئي للمتبرع في الترويسة -->
                        @if(Auth::user()->role === 'donor')
                            <a href="{{ route('leaderboard') }}" class="{{ Auth::user()->green_badge['class'] }} px-3.5 py-1.5 rounded-full text-[10px] font-black tracking-wide animate-pulse hover:scale-105 transition-all shadow-sm">
                                🏆 {{ Auth::user()->green_badge['name'] }}
                            </a>
                        @endif

                        <!-- جرس الإشعارات اللحظي المطور بالكامل بـ Alpine.js و Smart Polling -->
                        <div class="relative z-40">
                            <!-- زر الجرس المطور -->
                            <button @click="open = !open" class="p-2.5 text-charcoal-muted hover:text-charcoal bg-cream-200/80 hover:bg-cream-300/80 rounded-xl transition-all relative focus:outline-none border border-cream-300/60 shadow-sm">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span x-show="unreadCount > 0" class="absolute top-1.5 left-1.5 w-2.5 h-2.5 bg-rose-500 rounded-full border-2 border-white animate-pulse" style="display: none;"></span>
                            </button>

                            <!-- القائمة المنسدلة التفاعلية الفخمة لعرض التنبيهات اللحظية -->
                            <div x-show="open" @click.away="open = false" x-transition class="absolute left-0 mt-2 w-80 bg-white border border-cream-300 rounded-2xl shadow-xl py-3 z-50 text-right space-y-2" style="display: none;">
                                <div class="px-4 pb-2 border-b border-cream-200 flex justify-between items-center">
                                    <span class="text-xs font-extrabold text-charcoal">التنبيهات اللوجستية</span>
                                    <span x-show="unreadCount > 0" class="text-[10px] font-bold text-terracotta-600 hover:text-terracotta-700 transition-colors">
                                        <a href="{{ route('notifications.read-all') }}">تحديد كالمقروء</a>
                                    </span>
                                </div>

                                <div class="max-h-60 overflow-y-auto divide-y divide-cream-200">
                                    <!-- مصفوفة تكرار الإشعارات بـ Alpine.js لتعرض الإشعارات الحية فور وصولها -->
                                    <template x-for="notification in notifications" :key="notification.id">
                                        <a :href="'/notifications/' + notification.id + '/read'" class="block px-4 py-3 hover:bg-cream-100 transition-colors border-r-2 border-transparent hover:border-terracotta-500">
                                            <p class="text-xs text-charcoal leading-relaxed font-bold" x-text="notification.message"></p>
                                            <span class="text-[9px] text-charcoal-soft font-bold block mt-1.5" x-text="notification.time"></span>
                                        </a>
                                    </template>

                                    <div x-show="unreadCount === 0" class="py-8 text-center text-xs text-charcoal-soft">
                                        لا توجد تنبيهات جديدة في هذه اللحظة
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span class="px-3.5 py-2 text-xs font-bold rounded-full
                            @if(Auth::user()->status === 'active') bg-emerald-50 text-emerald-700 border border-emerald-100/50
                            @else bg-honey-50 text-honey-700 border border-honey-100 @endif animate-pulse shadow-sm">
                            {{ Auth::user()->status === 'active' ? '● حساب موثق ونشط' : '● بانتظار توثيق الإدارة' }}
                        </span>

                        <div class="h-6 w-px bg-cream-300"></div>

                        <!-- إشعار بسيط باللغة -->
                        <span class="text-xs font-bold text-charcoal-muted bg-cream-200/80 px-2.5 py-1.5 rounded-lg border border-cream-300/60">عربي (RTL)</span>
                    </div>
                </header>

                <!-- مساحة العمل الرئيسية -->
                <main class="flex-grow p-6 md:p-8 overflow-y-auto">
                    {{ $slot }}
                </main>

            </div>

        </div>
    </body>
</html>