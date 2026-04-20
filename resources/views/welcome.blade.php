<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>منصة وصلني - للنقل التشاركي</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased font-sans bg-gray-50">
    <!-- القائمة العلوية -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-blue-600">وصلني</span>
                </div>
                <div class="flex space-x-4 rtl:space-x-reverse">
                    @if (Route::has('login' ))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-blue-600 font-medium">لوحة التحكم</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium">تسجيل الدخول</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">ابدأ الآن</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- القسم الترحيبي (Hero) -->
    <div class="relative bg-blue-600 py-20 lg:py-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center lg:text-right lg:w-1/2">
                <h1 class="text-4xl lg:text-6xl font-extrabold text-white mb-6 leading-tight">
                    سافر بذكاء، شارك رحلتك، ووفر تكاليفك!
                </h1>
                <p class="text-xl text-blue-100 mb-10">
                    منصة "وصلني" تربط أصحاب السيارات بالركاب المتوجهين لنفس الوجهة. تجربة سفر آمنة، اقتصادية، وممتعة.
                </p>
                <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4">
                    <a href="{{ route('trips.index') }}" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-100 transition shadow-lg">ابحث عن رحلة</a>
                    <a href="{{ route('trips.create') }}" class="bg-blue-800 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-blue-900 transition shadow-lg">أضف رحلتك كسائق</a>
                </div>
            </div>
        </div>
        <!-- شكل جمالي في الخلفية -->
        <div class="absolute top-0 right-0 -translate-y-12 translate-x-12 hidden lg:block">
            <svg width="600" height="600" fill="none" viewBox="0 0 600 600">
                <circle cx="300" cy="300" r="300" fill="url(#paint0_linear)" fill-opacity="0.2"/>
                <defs>
                    <linearGradient id="paint0_linear" x1="0" y1="0" x2="600" y2="600" gradientUnits="userSpaceOnUse">
                        <stop stop-color="white"/>
                        <stop offset="1" stop-color="white" stop-opacity="0"/>
                    </linearGradient>
                </defs>
            </svg>
        </div>
    </div>

    <!-- قسم المميزات -->
    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">لماذا تختار "وصلني"؟</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="text-center p-6 rounded-2xl bg-gray-50 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl">💰</div>
                    <h3 class="text-xl font-bold mb-4">توفير المال</h3>
                    <p class="text-gray-600">شارك تكاليف الوقود مع الركاب ووفر حتى 70% من مصاريف رحلتك.</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-gray-50 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl">🌍</div>
                    <h3 class="text-xl font-bold mb-4">صديق للبيئة</h3>
                    <p class="text-gray-600">تقليل عدد السيارات على الطريق يعني انبعاثات أقل وحماية أكبر لبيئتنا.</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-gray-50 hover:shadow-md transition">
                    <div class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl">🤝</div>
                    <h3 class="text-xl font-bold mb-4">مجتمع آمن</h3>
                    <p class="text-gray-600">تعرف على أشخاص جدد وكون صداقات خلال رحلاتك اليومية أو الطويلة.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- قسم كيف يعمل الموقع -->
    <div class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">كيف تبدأ رحلتك؟</h2>
            </div>
            <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex-1 text-center">
                    <span class="text-5xl font-black text-blue-200 block mb-4">01</span>
                    <h4 class="text-xl font-bold mb-2">أنشئ حسابك</h4>
                    <p class="text-gray-600">سجل في المنصة كصائق أو راكب في ثوانٍ.</p>
                </div>
                <div class="hidden md:block text-blue-300 text-4xl">➔</div>
                <div class="flex-1 text-center">
                    <span class="text-5xl font-black text-blue-200 block mb-4">02</span>
                    <h4 class="text-xl font-bold mb-2">ابحث أو أضف</h4>
                    <p class="text-gray-600">ابحث عن وجهتك أو أضف تفاصيل رحلتك القادمة.</p>
                </div>
                <div class="hidden md:block text-blue-300 text-4xl">➔</div>
                <div class="flex-1 text-center">
                    <span class="text-5xl font-black text-blue-200 block mb-4">03</span>
                    <h4 class="text-xl font-bold mb-2">انطلق معاً</h4>
                    <p class="text-gray-600">تواصل مع الطرف الآخر واستمتع برحلة مريحة.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- تذييل الصفحة -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-2xl font-bold mb-4">وصلني</p>
            <p class="text-gray-400 mb-8">مشروع تخرج متميز للنقل التشاركي الذكي.</p>
            <div class="border-t border-gray-800 pt-8 text-sm text-gray-500">
                &copy; 2026 منصة وصلني. جميع الحقوق محفوظة.
            </div>
        </div>
    </footer>
</body>
</html>
