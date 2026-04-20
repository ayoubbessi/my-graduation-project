<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('تفاصيل الرحلة') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-2xl font-bold text-blue-600 mb-4">{{ $trip->origin }} ➔ {{ $trip->destination }}</h3>
                        <div class="space-y-4">
                            <p><strong>وقت الانطلاق:</strong> {{ $trip->departure_time->format('Y-m-d H:i') }}</p>
                            <p><strong>المقاعد المتاحة:</strong> {{ $trip->available_seats }}</p>
                            <p><strong>السعر:</strong> {{ $trip->price ? $trip->price . 'د.ج' : 'مجاناً' }}</p>
                            <p><strong>السائق:</strong> {{ $trip->driver->name }}</p>
                            @if($trip->description)
                                <p><strong>الوصف:</strong> {{ $trip->description }}</p>
                            @endif
                        </div>

                        @if(Auth::id() !== $trip->user_id && $trip->status === 'available')
                            @php
                                $hasBooked = $trip->bookings->where('user_id', auth()->id())->whereIn('status', ['pending', 'confirmed'])->isNotEmpty();
                            @endphp
                            
                            @if($hasBooked)
                                <div class="mt-8 text-center bg-gray-200 text-gray-700 font-bold py-3 rounded-lg cursor-not-allowed">
                                    لقد قمت بحجز هذه الرحلة مسبقاً
                                </div>
                            @else
                                <form action="{{ route('trips.book', $trip) }}" method="POST" class="mt-8">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                                        طلب حجز مقعد
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold mb-4">الركاب المحجوزون</h4>
                        <ul class="divide-y divide-gray-200">
                            @forelse($trip->bookings as $booking)
                                <li class="py-3 flex justify-between items-center">
                                    <span>{{ $booking->user->name }}</span>
                                    <span class="px-2 py-1 text-xs rounded-full {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $booking->status === 'confirmed' ? 'مؤكد' : 'قيد الانتظار' }}
                                    </span>
                                </li>
                            @empty
                                <li class="py-3 text-gray-500">لا يوجد ركاب بعد.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
