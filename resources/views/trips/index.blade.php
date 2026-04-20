<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('الرحلات المتاحة') }}
            </h2>
            @if(Auth::user()->role === 'driver')
                <a href="{{ route('trips.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                  {{ __('إضافة رحلة جديدة') }}
                </a>
            @endif

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('trips.index') }}" method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="origin" placeholder="من أين؟" value="{{ request('origin') }}" class="border-gray-300 rounded-md shadow-sm">
                    <input type="text" name="destination" placeholder="إلى أين؟" value="{{ request('destination') }}" class="border-gray-300 rounded-md shadow-sm">
                    <button type="submit" class="bg-gray-800 text-white rounded-md px-4 py-2">بحث</button>
                </form>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($trips as $trip)
                        <div class="border rounded-lg p-4 hover:shadow-lg transition">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-sm font-bold text-blue-600">{{ $trip->origin }} ➔ {{ $trip->destination }}</span>
                                <span class="text-sm text-gray-500">{{ $trip->departure_time->format('Y-m-d H:i') }}</span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">السائق: {{ $trip->driver->name }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-green-600">{{ $trip->price ? $trip->price . 'د.ج' : 'مجاناً' }}</span>
                                <span class="text-sm text-gray-500">المقاعد: {{ $trip->available_seats }}</span>
                            </div>
                            <a href="{{ route('trips.show', $trip) }}" class="block text-center mt-4 bg-gray-100 hover:bg-gray-200 py-2 rounded font-bold transition">التفاصيل</a>
                            
                            @if(Auth::id() !== $trip->user_id)
                                @if($trip->bookings->isNotEmpty())
                                    <div class="block w-full text-center bg-gray-300 text-gray-700 py-2 rounded mt-2 font-bold cursor-not-allowed">
                                        محجوزة مسبقاً
                                    </div>
                                @else
                                    <form action="{{ route('trips.book', $trip) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" class="block w-full text-center bg-blue-500 hover:bg-blue-600 text-white py-2 rounded font-bold transition">
                                            طلب حجز
                                        </button>
                                    </form>
                                @endif
                            @else
                                <div class="block w-full text-center bg-blue-100 text-blue-800 py-2 rounded mt-2 font-bold">
                                    رحلتك الخاصة
                                </div>
                            @endif

                        </div>
                    @empty
                        <p class="col-span-full text-center text-gray-500">لا توجد رحلات متاحة حالياً.</p>


                    @endforelse
                </div>


                <div class="mt-6">
                    {{ $trips->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
