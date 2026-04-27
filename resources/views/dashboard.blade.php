<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('حسابي الشخصي') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">أهلاً بك يا {{ Auth::user()->name }}!</h3>

                    @if(Auth::user()->role === 'driver')
                        <p class="text-brand-600 mb-6 font-medium text-lg">أنت مسجل كـ **سائق**. يمكنك الآن إضافة رحلات جديدة وإدارة طلبات الركاب من قائمة "رحلاتي".</p>
                        
                        <!-- قسم التقييمات الخاصة بالسائق -->
                        <div class="mt-8 border-t border-gray-200 pt-8">
                            <h4 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                                <span>🌟 التقييم العام:</span>
                                <span class="text-accent-500">{{ number_format(Auth::user()->averageRating(), 1) }} / 5.0</span>
                            </h4>
                            
                            @php
                                $myReviews = Auth::user()->reviews()->with('passenger', 'trip')->latest()->get();
                            @endphp

                            @if($myReviews->count() > 0)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($myReviews as $review)
                                        <div class="bg-white border border-gray-100 rounded-xl p-5 shadow-sm hover:shadow-md transition">
                                            <div class="flex justify-between items-center mb-3 border-b border-gray-50 pb-2">
                                                <div class="font-bold text-gray-800 flex items-center gap-2">
                                                    <span class="bg-brand-100 text-brand-700 p-1 rounded-full text-xs">👤</span>
                                                    {{ $review->passenger->name }}
                                                </div>
                                                <div class="text-accent-400 text-lg" dir="ltr">
                                                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                                </div>
                                            </div>
                                            <p class="text-gray-600 text-base mb-3 italic">"{{ $review->comment ?? 'بدون تعليق' }}"</p>
                                            <div class="text-xs text-gray-400 flex justify-between items-center">
                                                <span>📅 {{ $review->created_at->diffForHumans() }}</span>
                                                <span class="bg-gray-100 px-2 py-1 rounded">🚗 {{ $review->trip->origin }} ➔ {{ $review->trip->destination }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="bg-accent-50 border border-accent-100 text-accent-700 p-6 rounded-xl flex items-center gap-4">
                                    <span class="text-3xl">🎯</span>
                                    <div>
                                        <h5 class="font-bold text-lg mb-1">لا يوجد لديك تقييمات حتى الآن</h5>
                                        <p>قم بإكمال رحلاتك بنجاح وسيقوم الركاب بتقييم مستوى قيادتك ومعاملتك هنا!</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                    @elseif(Auth::user()->role === 'passenger')
                        <p class="text-green-600">أنت مسجل كـ **مسافر**. يمكنك البحث عن رحلات وحجز مقعدك من قائمة "البحث عن رحلة".</p>
                    @else
                        <p class="text-red-600">أنت مسجل كـ **مدير للنظام**. يمكنك الدخول للوحة التحكم الإدارية من القائمة العلوية.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

