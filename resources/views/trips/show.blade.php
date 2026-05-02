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
                            @if($trip->allows_packages)
                                <p class="text-blue-600 font-bold">📦 هذه الرحلة تقبل إرسال البضائع والطرود</p>
                                @if($trip->package_price)
                                    <p><strong>سعر نقل الطرد (تقريبي):</strong> {{ $trip->package_price }} د.ج</p>
                                @endif
                            @endif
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
                                <form action="{{ route('trips.book', $trip) }}" method="POST" class="mt-8 space-y-4 bg-gray-50 p-4 rounded-lg border" id="booking_form">
                                    @csrf
                                    
                                    @if($trip->allows_packages)
                                    <div class="flex items-center space-x-6 space-x-reverse mb-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="is_package" value="0" class="form-radio text-green-600 h-5 w-5" checked onchange="togglePackageFields(false)">
                                            <span class="mr-2 font-bold text-gray-700">حجز مقعد راكب</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="is_package" value="1" class="form-radio text-blue-600 h-5 w-5" onchange="togglePackageFields(true)">
                                            <span class="mr-2 font-bold text-gray-700">إرسال طرد / بضاعة</span>
                                        </label>
                                    </div>
                                    @else
                                        <input type="hidden" name="is_package" value="0">
                                    @endif

                                    <div id="seats_container">
                                        <label for="seats_booked" class="block text-sm font-bold text-gray-700">
                                            <span id="seats_label">عدد المقاعد المطلوبة:</span>
                                        </label>
                                        <input type="number" name="seats_booked" id="seats_booked" min="1" max="{{ $trip->available_seats }}" value="1" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                                        <p class="text-xs text-gray-500 mt-1" id="seats_help_text" style="display: none;">الطرود تستهلك من مساحة المقاعد، حدد المساحة التقديرية (كم مقعد يعادل طردك).</p>
                                    </div>

                                    <div id="package_details_container" style="display: none;" class="mt-4">
                                        <label for="package_description" class="block text-sm font-bold text-gray-700">وصف الطرد / البضاعة:</label>
                                        <textarea name="package_description" id="package_description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="اذكر وزن الطرد تقريباً، الحجم، ومحتوياته..."></textarea>
                                    </div>

                                    <button type="submit" id="submit_button" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                                        طلب حجز مقعد
                                    </button>
                                </form>

                                @if($trip->allows_packages)
                                <script>
                                    function togglePackageFields(isPackage) {
                                        const packageContainer = document.getElementById('package_details_container');
                                        const seatsLabel = document.getElementById('seats_label');
                                        const seatsHelpText = document.getElementById('seats_help_text');
                                        const submitButton = document.getElementById('submit_button');
                                        const packageDescription = document.getElementById('package_description');

                                        if (isPackage) {
                                            packageContainer.style.display = 'block';
                                            seatsLabel.textContent = 'المساحة المطلوبة للطرد (بما يعادل عدد المقاعد):';
                                            seatsHelpText.style.display = 'block';
                                            submitButton.textContent = 'طلب إرسال طرد';
                                            submitButton.classList.replace('bg-green-600', 'bg-blue-600');
                                            submitButton.classList.replace('hover:bg-green-700', 'hover:bg-blue-700');
                                            packageDescription.required = true;
                                        } else {
                                            packageContainer.style.display = 'none';
                                            seatsLabel.textContent = 'عدد المقاعد المطلوبة:';
                                            seatsHelpText.style.display = 'none';
                                            submitButton.textContent = 'طلب حجز مقعد';
                                            submitButton.classList.replace('bg-blue-600', 'bg-green-600');
                                            submitButton.classList.replace('hover:bg-blue-700', 'hover:bg-green-700');
                                            packageDescription.required = false;
                                        }
                                    }
                                </script>
                                @endif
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
                            
                            @if($trip->driver->car_model || $trip->driver->license_plate || $trip->driver->phone_number)
                                <div class="bg-white p-3 rounded border text-sm text-gray-700">
                                    @if($trip->driver->phone_number)
                                        <p class="mb-1"><span class="font-bold">📞 رقم الهاتف:</span> <a href="tel:{{ $trip->driver->phone_number }}" class="text-blue-600 font-bold" dir="ltr">{{ $trip->driver->phone_number }}</a></p>
                                    @endif
                                    @if($trip->driver->car_model)
                                        <p class="mb-1"><span class="font-bold">🚗 السيارة:</span> {{ $trip->driver->car_model }} ({{ $trip->driver->car_color ?? 'لون غير محدد' }})</p>
                                    @endif
                                    @if($trip->driver->license_plate)
                                        <p><span class="font-bold">🔢 رقم اللوحة:</span> <span class="bg-yellow-100 px-2 py-0.5 rounded font-mono border border-yellow-300" dir="ltr">{{ $trip->driver->license_plate }}</span></p>
                                    @endif
                                </div>
                            @endif
                        </div>



                        <h4 class="text-lg font-semibold mb-4">الركاب المحجوزون</h4>
                        <ul class="divide-y divide-gray-200">
                            @forelse($trip->bookings as $booking)
                                    <li class="py-3 flex justify-between items-center">
                                        <span>
                                            {{ $booking->user->name }} 
                                            @if($booking->is_package)
                                                <span class="text-blue-600 font-bold ml-1">📦 (طرد)</span>
                                            @endif
                                            <span class="text-xs text-gray-500">({{ $booking->seats_booked }} {{ $booking->is_package ? 'مساحة' : 'مقاعد' }})</span>
                                        </span>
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
