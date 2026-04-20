<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight text-center">مركز إدارة النظام</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <!-- بطاقة المستخدمين -->
                <a href="{{ route('admin.users.index') }}" class="transform hover:scale-105 transition duration-300">
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl border-b-8 border-blue-500 p-8 text-center">
                        <div class="text-blue-500 mb-4"><svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg></div>
                        <h3 class="text-2xl font-bold text-gray-800">إدارة المستخدمين</h3>
                        <p class="text-4xl font-black text-blue-600 mt-2">{{ $stats['users_count'] }}</p>
                        <p class="text-gray-500 mt-4 text-sm">اضغط للدخول والتحكم</p>
                    </div>
                </a>

                <!-- بطاقة الرحلات -->
                <a href="{{ route('admin.trips.index') }}" class="transform hover:scale-105 transition duration-300">
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl border-b-8 border-green-500 p-8 text-center">
                        <div class="text-green-500 mb-4"><svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        <h3 class="text-2xl font-bold text-gray-800">إدارة الرحلات</h3>
                        <p class="text-4xl font-black text-green-600 mt-2">{{ $stats['trips_count'] }}</p>
                        <p class="text-gray-500 mt-4 text-sm">اضغط لمراجعة الرحلات</p>
                    </div>
                </a>

                <!-- بطاقة الحجوزات -->
                <a href="{{ route('admin.bookings.index') }}" class="transform hover:scale-105 transition duration-300">
                    <div class="bg-white overflow-hidden shadow-lg rounded-xl border-b-8 border-purple-500 p-8 text-center">
                        <div class="text-purple-500 mb-4"><svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg></div>
                        <h3 class="text-2xl font-bold text-gray-800">إدارة الحجوزات</h3>
                        <p class="text-4xl font-black text-purple-600 mt-2">{{ $stats['bookings_count'] }}</p>
                        <p class="text-gray-500 mt-4 text-sm">اضغط لمتابعة الحجوزات</p>
                    </div>
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
