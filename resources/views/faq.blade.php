<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('الأسئلة الشائعة - FAQ') }}
        </h2>
    </x-slot>

    <div class="py-12 w-full" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="text-center mb-12">
                <h3 class="text-4xl font-black text-gray-900 mb-4 drop-shadow-sm">كيف يمكننا مساعدتك؟</h3>
                <p class="text-xl text-gray-600 font-medium">إليك إجابات لأكثر الأسئلة شيوعاً حول منصة Parties.jo</p>
            </div>

            <!-- أسئلة العرسان (الزبائن) -->
            <div class="mb-12">
                <h4 class="text-2xl font-bold text-amber-700 mb-6 flex items-center gap-2 border-b-2 border-amber-200 pb-2">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    أسئلة العرسان (الزبائن)
                </h4>
                
                <div class="space-y-4">
                    <!-- Q1 -->
                    <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                        <button @click="expanded = !expanded" class="w-full px-6 py-5 text-right flex justify-between items-center focus:outline-none">
                            <span class="font-bold text-lg text-gray-900">1. كيف بقدر أحجز قاعة أو خدمة من الموقع؟</span>
                            <svg class="w-5 h-5 text-amber-600 transform transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="expanded" x-collapse>
                            <div class="px-6 pb-5 text-gray-600 leading-relaxed font-medium">
                                العملية بسيطة جداً! كل اللي عليك تعمله هو إنشاء حساب كزبون، وتصفح الخدمات الموجودة (قاعات، تصوير، زفات، إلخ). لما تلاقي الخدمة اللي بتناسبك، اختار التاريخ المناسب واكبس على زر "احجز الآن"، وكمل إجراءات الدفع لتأكيد حجزك.
                            </div>
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                        <button @click="expanded = !expanded" class="w-full px-6 py-5 text-right flex justify-between items-center focus:outline-none">
                            <span class="font-bold text-lg text-gray-900">2. هل الدفع بيكون إلكتروني (Visa/CliQ) ولا كاش يوم الحفل؟</span>
                            <svg class="w-5 h-5 text-amber-600 transform transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="expanded" x-collapse>
                            <div class="px-6 pb-5 text-gray-600 leading-relaxed font-medium">
                                لضمان وتأكيد حجزك، يتم دفع عربون للخدمة وللمزيد اكثر تواصل مع مزود الخدمة بالتفصيل.
                            </div>
                        </div>
                    </div>

                    <!-- Q3 -->
                    <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                        <button @click="expanded = !expanded" class="w-full px-6 py-5 text-right flex justify-between items-center focus:outline-none">
                            <span class="font-bold text-lg text-gray-900">3. هل بقدر ألغي الحجز أو أأجله؟</span>
                            <svg class="w-5 h-5 text-amber-600 transform transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="expanded" x-collapse>
                            <div class="px-6 pb-5 text-gray-600 leading-relaxed font-medium">
                                نعم، بتقدر تدير حجوزاتك من خلال صفحة "حجوزاتي". في حال طلب التأجيل، بيعتمد الموضوع على توفر الخدمة بالتاريخ الجديد عند مزود الخدمة. أما في حال الإلغاء، فاسترجاع العربون بيعتمد على سياسة مزود الخدمة (مثلاً: استرجاع كامل إذا تم الإلغاء قبل 30 يوم من الحفل، أو عدم استرجاع في حال الإلغاء قبل موعد الحفل بأسبوع). يرجى قراءة سياسة الإلغاء الخاصة بكل خدمة قبل الحجز.
                            </div>
                        </div>
                    </div>

                    <!-- Q4 -->
                    <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                        <button @click="expanded = !expanded" class="w-full px-6 py-5 text-right flex justify-between items-center focus:outline-none">
                            <span class="font-bold text-lg text-gray-900">4. كيف بقدر أكتب تقييم (Review) للخدمة بعد العرس؟</span>
                            <svg class="w-5 h-5 text-amber-600 transform transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="expanded" x-collapse>
                            <div class="px-6 pb-5 text-gray-600 leading-relaxed font-medium">
                                لضمان مصداقية التقييمات في منصة Parties.jo، لا يمكن لأي شخص كتابة تقييم إلا إذا كان قد حجز الخدمة فعلياً وتمت الموافقة عليها. بعد انتهاء موعد الحفل، رح يظهرلك زر "اكتب تقييماً" بجانب الخدمة في صفحة "حجوزاتي"، لتشارك تجربتك وتفيد العرسان الجداد.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- أسئلة مزودي الخدمات -->
            <div>
                <h4 class="text-2xl font-bold text-amber-700 mb-6 flex items-center gap-2 border-b-2 border-amber-200 pb-2">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    أسئلة مزودي الخدمات
                </h4>
                
                <div class="space-y-4">
                    <!-- Q1 -->
                    <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                        <button @click="expanded = !expanded" class="w-full px-6 py-5 text-right flex justify-between items-center focus:outline-none">
                            <span class="font-bold text-lg text-gray-900">1. كيف بقدر أسجل قاعتي أو محلي بالموقع؟</span>
                            <svg class="w-5 h-5 text-amber-600 transform transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="expanded" x-collapse>
                            <div class="px-6 pb-5 text-gray-600 leading-relaxed font-medium">
                                انضمامك لعائلة Parties.jo بيتم بخطوات سريعة. اكبس على زر "سجل كمزود خدمة" أعلى الصفحة، وعبي بياناتك واسم محلك. فريق الدعم رح يراجع طلبك خلال 24 ساعة، وبمجرد الموافقة، بتقدر تدخل على لوحة التحكم الخاصة فيك وترفع صور خدماتك وتبلش تستقبل حجوزات.
                            </div>
                        </div>
                    </div>

                    <!-- Q2 -->
                    <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                        <button @click="expanded = !expanded" class="w-full px-6 py-5 text-right flex justify-between items-center focus:outline-none">
                            <span class="font-bold text-lg text-gray-900">2. هل الموقع بياخذ عمولة على كل حجز؟ وكم نسبتها؟</span>
                            <svg class="w-5 h-5 text-amber-600 transform transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="expanded" x-collapse>
                            <div class="px-6 pb-5 text-gray-600 leading-relaxed font-medium">
                                التسجيل وعرض خدماتك على المنصة مجاني تماماً. المنصة تتقاضى عمولة رمزية (مثلاً: 5%) فقط على الحجوزات المؤكدة والناجحة التي تتم من خلال الموقع. هذا يعني أننا لا نربح إلا إذا ربحت أنت.
                            </div>
                        </div>
                    </div>

                    <!-- Q3 -->
                    <div x-data="{ expanded: false }" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition-all duration-300 hover:shadow-md">
                        <button @click="expanded = !expanded" class="w-full px-6 py-5 text-right flex justify-between items-center focus:outline-none">
                            <span class="font-bold text-lg text-gray-900">3. كيف بستلم أرباحي من الحجوزات؟</span>
                            <svg class="w-5 h-5 text-amber-600 transform transition-transform duration-300" :class="{ 'rotate-180': expanded }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="expanded" x-collapse>
                            <div class="px-6 pb-5 text-gray-600 leading-relaxed font-medium">
                                يتم تحويل مستحقاتك المالية (بعد خصم عمولة المنصة) بشكل دوري وسريع. يمكنك اختيار استلام أرباحك عبر تحويل بنكي مباشر إلى حسابك، أو عبر محافظ الدفع الإلكتروني (CliQ)، وذلك خلال 3 أيام عمل من تاريخ اكتمال الحفل بنجاح.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Link -->
            <div class="mt-16 text-center">
                <p class="text-gray-600 mb-4 font-medium">لم تجد إجابة لسؤالك؟ نحن هنا لمساعدتك.</p>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-600 to-amber-500 hover:from-amber-500 hover:to-amber-400 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    تواصل معنا
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
