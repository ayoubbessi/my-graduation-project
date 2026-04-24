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
                            @if($trip->description)
                                <p><strong>الوصف:</strong> {{ $trip->description }}</p>
                            @endif
                        </div>

                        @if(Auth::id() !== $trip->user_id && $trip->status->value === 'available')
                            @php
                                $hasBooked = $trip->bookings->where('user_id', auth()->id())->whereIn('status', [\App\Enums\BookingStatus::PENDING, \App\Enums\BookingStatus::CONFIRMED])->isNotEmpty();
                            @endphp
                            
                            @if($hasBooked)
                                <div class="mt-8 text-center bg-gray-200 text-gray-700 font-bold py-3 rounded-lg cursor-not-allowed">
                                    لقد قمت بحجز هذه الرحلة مسبقاً
                                </div>
                            @else
                                <form action="{{ route('trips.book', $trip) }}" method="POST" class="mt-8 space-y-4 bg-gray-50 p-4 rounded-lg border">
                                    @csrf
                                    <div>
                                        <label for="seats_booked" class="block text-sm font-bold text-gray-700">عدد المقاعد المطلوبة:</label>
                                        <input type="number" name="seats_booked" id="seats_booked" min="1" max="{{ $trip->available_seats }}" value="1" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                                    </div>
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                                        طلب حجز مقعد
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <div>
                        <!-- Driver Profile Card -->
                        <div class="bg-blue-50 rounded-lg p-6 mb-6 border border-blue-100 shadow-sm">
                            <h4 class="text-lg font-semibold text-blue-800 mb-4 border-b border-blue-200 pb-2">معلومات السائق</h4>
                            <div class="flex items-center gap-4 mb-4">
                                @if($trip->driver->avatar)
                                    <img src="{{ asset('storage/' . $trip->driver->avatar) }}" alt="Avatar" class="w-16 h-16 rounded-full object-cover shadow border-2 border-white">
                                @else
                                    <div class="w-16 h-16 bg-blue-200 text-blue-700 rounded-full flex items-center justify-center font-bold text-2xl shadow border-2 border-white">
                                        {{ mb_substr($trip->driver->name, 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <h5 class="font-bold text-gray-800 text-lg">{{ $trip->driver->name }}</h5>
                                    <p class="text-yellow-500 font-bold text-sm">
                                        ⭐️ {{ number_format($trip->driver->averageRating(), 1) }} 
                                        <span class="text-gray-500 font-normal">({{ $trip->driver->reviews->count() }} تقييم)</span>
                                    </p>
                                </div>
                            </div>
                            
                            @if($trip->driver->car_model || $trip->driver->license_plate)
                                <div class="bg-white p-3 rounded border text-sm text-gray-700">
                                    <p class="mb-1"><span class="font-bold">🚗 السيارة:</span> {{ $trip->driver->car_model ?? 'غير محدد' }} ({{ $trip->driver->car_color ?? 'لون غير محدد' }})</p>
                                    @if($trip->driver->license_plate)
                                        <p><span class="font-bold">🔢 رقم اللوحة:</span> <span class="bg-yellow-100 px-2 py-0.5 rounded font-mono border border-yellow-300" dir="ltr">{{ $trip->driver->license_plate }}</span></p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Google Maps Iframe -->
                        <div class="bg-gray-100 rounded-lg overflow-hidden border shadow-sm mb-6 h-64">
                            <iframe 
                                width="100%" 
                                height="100%" 
                                frameborder="0" 
                                style="border:0"
                                src="https://maps.google.com/maps?saddr={{ urlencode($trip->origin . ', Algeria') }}&daddr={{ urlencode($trip->destination . ', Algeria') }}&output=embed" 
                                allowfullscreen>
                            </iframe>
                        </div>

                        <h4 class="text-lg font-semibold mb-4">الركاب المحجوزون</h4>
                        <ul class="divide-y divide-gray-200">
                            @forelse($trip->bookings as $booking)
                                <li class="py-3 flex justify-between items-center">
                                    <span>{{ $booking->user->name }} <span class="text-xs text-gray-500">({{ $booking->seats_booked }} مقاعد)</span></span>
                                    <span class="px-2 py-1 text-xs rounded-full {{ $booking->status->value === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $booking->status->value === 'confirmed' ? 'مؤكد' : 'قيد الانتظار' }}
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
