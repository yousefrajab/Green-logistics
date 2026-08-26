<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-xl text-charcoal leading-tight">
            {{ __('💬 مركز جود للرسائل الفورية') }}
        </h2>
    </x-slot>

    <!-- نفعّل الـ Alpine.js لإدارة الدردشة الفردية بالكامل من شاشة واحدة بـ AJAX اللحظي وبث حي [2, 6] -->
    <div 
        x-data="{
            activeContact: null,
            activeContactName: '',
            activeContactRole: '',
            activeContactAvatar: '',
            newMessage: '',
            messages: [],
            loadingChat: false,
            // دالة تحديد وفتح المحادثة الفردية مع شخص معين
            selectContact(id, name, role, avatar) {
                this.activeContact = id;
                this.activeContactName = name;
                this.activeContactRole = role;
                this.activeContactAvatar = avatar;
                this.messages = [];
                this.fetchMessages();
            },
            // دالة جلب الرسائل الخاصة دورياً بـ Smart Polling كل 3 ثوانٍ [2]
            fetchMessages() {
                if (!this.activeContact) return;
                fetch('/chat/messages/' + this.activeContact)
                    .then(response => response.json())
                    .then(data => {
                        this.messages = data;
                        // نزول تلقائي ناعم لآخر رسالة مبعوثة [2]
                        this.$nextTick(() => {
                            var chatArea = document.getElementById('private-chat-area');
                            if (chatArea) chatArea.scrollTop = chatArea.scrollHeight;
                        });
                    });
            },
            // دالة إرسال رسالة خاصة فوراً بالـ AJAX دون ريفريش [4]
            send() {
                if (this.newMessage.trim() === '' || !this.activeContact) return;
                fetch('/chat/messages/' + this.activeContact, {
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
                    this.fetchMessages(); // تحديث القائمة فورياً
                });
            }
        }"
        {{-- <!-- نقوم بتفعيل التكرار التلقائي لفحص الرسائل الحية كل 3 ثوانٍ في الخلفية [2, 6] --> --}}
        x-init="setInterval(() => fetchMessages(), 3000)"
        class="bg-white overflow-hidden shadow-sm rounded-3xl border border-cream-200 flex flex-col md:flex-row min-h-[500px]"
    >

        <!-- =========================================================
             القسم الأيمن: قائمة جهات الاتصال النشطة بالمنصة (المستكشف الفخم)
        ========================================================== -->
        <aside class="w-full md:w-80 border-l border-cream-200 p-6 flex flex-col space-y-4 shrink-0 bg-cream-100/30">
            <div class="pb-2 border-b border-cream-200">
                <h3 class="text-sm font-extrabold text-charcoal">الأعضاء النشطين للتنسيق</h3>
                <p class="text-[10px] text-charcoal-soft mt-1">اضغط على أي عضو لبدء محادثة معه، أو اضغط أيقونة العين لعرض بروفايله وتقييماته [6].</p>
            </div>

            <!-- قائمة جهات الاتصال بالتكرار المأمن تداخل الضغط -->
            <div class="space-y-2 overflow-y-auto max-h-[380px] pr-1">
                @foreach($contacts as $contact)
                    @php
                        $avatarUrl = $contact->profile?->avatar ? asset('storage/' . $contact->profile->avatar) : '';
                        $initial = mb_substr($contact->name, 0, 1);
                        $roleName = $contact->role === 'donor' ? 'جهة متبرعة' : ($contact->role === 'receiver' ? 'جمعية مستلمة' : 'مندوب توصيل');
                        $roleClass = $contact->role === 'donor' ? 'bg-terracotta-50 text-terracotta-700' : ($contact->role === 'receiver' ? 'bg-blue-50 text-blue-700' : 'bg-indigo-50 text-indigo-700');
                    @endphp
                    
                    <!-- حوّلنا الزر لحاوية div لتجنب تداخل الضغط بين الشات والبروفايل المفتوح [6] -->
                    <div :class="activeContact === {{ $contact->id }} ? 'bg-terracotta-50/50 border-terracotta-500/20' : 'hover:bg-cream-200/50 border-transparent'"
                         class="w-full flex items-center justify-between p-3 rounded-2xl border transition-all group"
                    >
                        <!-- الجزء الأيمن: عند الضغط عليه يفتح الشات [6] -->
                        <div class="flex items-center cursor-pointer flex-grow" 
                             @click="selectContact({{ $contact->id }}, '{{ $contact->name }}', '{{ $roleName }}', '{{ $avatarUrl }}')">
                            <!-- الصورة الشخصية -->
                            <div class="w-10 h-10 rounded-xl overflow-hidden shrink-0 flex items-center justify-center bg-terracotta-100/50 text-terracotta-500 font-extrabold text-sm border border-terracotta-500/10">
                                @if($contact->profile?->avatar)
                                    <img class="w-full h-full object-cover" src="{{ asset('storage/' . $contact->profile->avatar) }}" alt="{{ $contact->name }}">
                                @else
                                    <span>{{ mb_substr($contact->name, 0, 1) }}</span>
                                @endif
                            </div>
                            
                            <div class="mr-3 space-y-1">
                                <p class="text-xs font-bold text-charcoal group-hover:text-terracotta-700 transition-colors">{{ $contact->name }}</p>
                                <span class="px-2 py-0.5 text-[8px] font-bold rounded-md {{ $roleClass }}">{{ $roleName }}</span>
                            </div>
                        </div>

                        <!-- الجزء الأيسر: زر العين المستقل لفتح البروفايل في صفحة مستقلة [6] -->
                        <div class="flex items-center space-x-2 space-x-reverse shrink-0 mr-2">
                            @if($contact->unread_messages_count > 0)
                                <span x-show="activeContact !== {{ $contact->id }}" class="bg-rose-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full shrink-0 animate-pulse">
                                    {{ $contact->unread_messages_count }}
                                </span>
                            @endif

                            <a href="{{ route('profile.public', $contact->id) }}" class="p-1.5 hover:bg-white rounded-xl text-charcoal-soft hover:text-terracotta-500 border border-transparent hover:border-cream-200 shadow-sm transition-all focus:outline-none" title="عرض السمعة والتقييمات">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>

        <!-- =========================================================
             القسم الأيسر: شاشة المحادثة النشطة (مجهز بالهيدر المربوط بـ بروفايل العضو) [6]
        ========================================================== -->
        <div class="flex-grow flex flex-col justify-between min-h-[450px]">
            
            <!-- حالة عدم اختيار أي جهة اتصال -->
            <div x-show="!activeContact" class="flex-grow flex flex-col items-center justify-center p-12 text-center my-auto space-y-4">
                <div class="p-4 bg-terracotta-50 text-terracotta-500 rounded-3xl animate-bounce">
                    💬
                </div>
                <h3 class="text-sm font-bold text-charcoal">مرحباً بك في مركز جود للرسائل الفورية</h3>
                <p class="text-xs text-charcoal-soft max-w-sm leading-relaxed">اختر جهة اتصال أو أي مندوب/جمعية من القائمة الجانبية اليمنى لبدء التنسيق المباشر والآمن معه وبث حي.</p>
            </div>

            <!-- واجهة المحادثة النشطة المفتوحة -->
            <div x-show="activeContact" class="flex-grow flex flex-col justify-between h-full" style="display: none;">
                
                <!-- [تحديث التوجيه الفاخر]: جعل هيدر الشات بالكامل رابطاً ينقلك تلقائياً لبروفايل وسمعة العضو المفتوح [6] -->
                <a :href="'/users/' + activeContact + '/profile'" class="px-6 py-4 border-b border-cream-200 flex items-center space-x-3 space-x-reverse bg-cream-100/20 hover:bg-cream-200/50 border-r-4 border-transparent hover:border-terracotta-500 cursor-pointer transition-all group z-10">
                    <div class="w-10 h-10 rounded-xl overflow-hidden bg-terracotta-100 text-terracotta-500 flex items-center justify-center font-bold text-sm border border-terracotta-500/10 group-hover:scale-105 transition-transform shrink-0">
                        <template x-if="activeContactAvatar">
                            <img class="w-full h-full object-cover" :src="activeContactAvatar" alt="Avatar">
                        </template>
                        <template x-if="!activeContactAvatar">
                            <span x-text="activeContactName.substring(0, 1)"></span>
                        </template>
                    </div>
                    <div class="mr-3">
                        <h4 class="text-sm font-extrabold text-charcoal group-hover:text-terracotta-500 transition-colors" x-text="activeContactName"></h4>
                        <span class="px-2 py-0.5 text-[8px] font-bold rounded-md bg-terracotta-50 text-terracotta-700 border border-terracotta-100 mt-1 inline-block" x-text="activeContactRole"></span>
                    </div>
                </a>

                <!-- ساحة عرض الرسائل الخاصة المنسقة (تتحدث وتنزول تلقائياً كل 3 ثوانٍ) -->
                <div id="private-chat-area" class="flex-grow p-6 overflow-y-auto space-y-4 flex flex-col scroll-smooth max-h-[300px]">
                    <template x-for="msg in messages" :key="msg.id">
                        <div :class="msg.is_me ? 'self-start text-right' : 'self-end text-left'" class="max-w-[70%] space-y-0.5">
                            <div :class="msg.is_me ? 'bg-terracotta-500 text-white rounded-br-none shadow-md shadow-terracotta-100' : 'bg-cream-200 text-charcoal rounded-bl-none'" class="px-3.5 py-2 rounded-2xl text-xs font-semibold leading-relaxed">
                                <span x-text="msg.message"></span>
                            </div>
                            <span class="text-[8px] text-charcoal-soft font-semibold block" x-text="msg.time"></span>
                        </div>
                    </template>
                    
                    <div x-show="messages.length === 0" class="py-12 text-center text-xs text-charcoal-soft font-semibold">
                        لا توجد رسائل سابقة مع هذا العضو. ابدأ بمراسلته للتنسيق الميداني الآمن الآن!
                    </div>
                </div>

                <!-- حقل إرسال الرسالة السريع المطور بـ AJAX -->
                <div class="p-4 border-t border-cream-200 bg-white">
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="newMessage" @keydown.enter.prevent="send()" placeholder="اكتب رسالتك الخاصة هنا للتنسيق..." class="flex-grow border-cream-300 focus:border-terracotta-500 focus:ring-terracotta-500 rounded-xl text-xs py-2.5 px-4 bg-cream-100 font-semibold">
                        <button type="button" @click="send()" class="p-2.5 bg-terracotta-500 hover:bg-terracotta-700 text-white rounded-xl shadow-md transition-colors focus:outline-none">
                            <svg class="w-4 h-4 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>