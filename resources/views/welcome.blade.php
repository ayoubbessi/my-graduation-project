<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>منصة وصلني - للنقل التشاركي</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9', // Sky blue for primary brand
                            600: '#0284c7', // Darker sky blue for hover
                            700: '#0369a1',
                            900: '#0c4a6e',
                        },
                        accent: {
                            400: '#fbbf24', // Amber/Taxi yellow
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="antialiased font-sans bg-gray-50">
    <!-- القائمة العلوية -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-3xl">🚗</span>
                    <span class="text-2xl font-black text-brand-600 tracking-wider"><span class="text-gray-800">وصلني</span></span>
                </div>
                <div class="flex space-x-4 rtl:space-x-reverse">
                    @if (Route::has('login' ))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-brand-600 font-medium">حسابي</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-brand-600 font-medium">تسجيل الدخول</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-700 transition">ابدأ الآن</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- القسم الترحيبي (Hero) -->
    <div class="relative py-20 lg:py-40 overflow-hidden bg-gray-900">
        <!-- صورة الخلفية -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&q=80&w=1920" alt="Background" class="w-full h-full object-cover opacity-50">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col items-center">
            <div class="text-center w-full max-w-4xl">
                <h1 class="text-4xl lg:text-6xl font-black text-white mb-6 leading-tight drop-shadow-2xl">
                    سافر بذكاء، شارك رحلتك،<br><span class="text-accent-400">ووفر تكاليفك!</span>
                </h1>
                <p class="text-xl text-gray-200 mb-12 drop-shadow-lg font-medium">
                    منصة "وصلني" تربط أصحاب السيارات بالركاب المتوجهين لنفس الوجهة.<br>تجربة سفر آمنة، اقتصادية، وممتعة.
                </p>

                <!-- مربع البحث السريع -->
                <div class="bg-white/95 backdrop-blur-md p-6 rounded-2xl shadow-2xl border border-gray-200">
                    <form action="{{ route('trips.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1 text-right">
                            <label class="block text-sm font-bold text-gray-700 mb-2">📍 الانطلاق من:</label>
                            <input type="text" name="origin" placeholder="مثال: الجزائر العاصمة" class="w-full border-gray-300 rounded-xl focus:ring-brand-500 focus:border-brand-500 py-3 bg-gray-50 text-lg">
                        </div>
                        <div class="hidden md:flex items-center justify-center pt-6 text-gray-400 text-3xl">
                            ➔
                        </div>
                        <div class="flex-1 text-right">
                            <label class="block text-sm font-bold text-gray-700 mb-2">🎯 الوجهة إلى:</label>
                            <input type="text" name="destination" placeholder="مثال: وهران" class="w-full border-gray-300 rounded-xl focus:ring-brand-500 focus:border-brand-500 py-3 bg-gray-50 text-lg">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full md:w-auto bg-brand-600 hover:bg-brand-700 text-white font-bold py-3 px-8 rounded-xl transition shadow-lg text-lg flex items-center justify-center gap-2">
                                <span>ابحث</span>
                                <span class="text-2xl">🔍</span>
                            </button>
                        </div>
                    </form>
                </div>
                
                @guest
                <div class="mt-12 flex justify-center gap-6">
                    <a href="{{ route('register') }}" class="bg-accent-500 hover:bg-accent-600 text-white px-8 py-4 rounded-xl font-bold text-xl transition shadow-xl transform hover:-translate-y-1">🚀 انضم إلينا الآن!</a>
                </div>
                @endguest
            </div>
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
                    <div class="w-16 h-16 bg-brand-100 text-brand-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl">💰</div>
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
                    <span class="text-5xl font-black text-brand-200 block mb-4">01</span>
                    <h4 class="text-xl font-bold mb-2">أنشئ حسابك</h4>
                    <p class="text-gray-600">سجل في المنصة كصائق أو راكب في ثوانٍ.</p>
                </div>
                <div class="hidden md:block text-brand-300 text-4xl">➔</div>
                <div class="flex-1 text-center">
                    <span class="text-5xl font-black text-brand-200 block mb-4">02</span>
                    <h4 class="text-xl font-bold mb-2">ابحث أو أضف</h4>
                    <p class="text-gray-600">ابحث عن وجهتك أو أضف تفاصيل رحلتك القادمة.</p>
                </div>
                <div class="hidden md:block text-brand-300 text-4xl">➔</div>
                <div class="flex-1 text-center">
                    <span class="text-5xl font-black text-brand-200 block mb-4">03</span>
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
