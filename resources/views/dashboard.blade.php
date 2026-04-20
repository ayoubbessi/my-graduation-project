<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('لوحة التحكم') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">أهلاً بك يا {{ Auth::user()->name }}!</h3>

                    @if(Auth::user()->role === 'driver')
                        <p class="text-blue-600">أنت مسجل كـ **سائق**. يمكنك الآن إضافة رحلات جديدة وإدارة طلبات الركاب من قائمة "رحلاتي".</p>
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

