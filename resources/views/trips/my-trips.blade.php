<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ Auth::user()->role === 'driver' ? __('لوحة تحكم السائق - رحلاتي') : __('لوحة تحكم المسافر - حجوزاتي') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- رسائل النجاح والخطأ -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- ========================================== -->
            <!-- قسم السائق: يظهر فقط إذا كان المستخدم سائق -->
            <!-- ========================================== -->
            @if(Auth::user()->role === 'driver')
                <div class="bg-white p-6 shadow sm:rounded-lg border-t-4 border-blue-500">
                    <h3 class="text-lg font-bold mb-6 text-blue-600 border-b pb-2">الرحلات التي أقودها وطلبات الركاب</h3>

                    @forelse($drivingTrips as $trip)
                        <div class="border rounded-lg p-4 mb-6 bg-gray-50 shadow-sm">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center font-bold mb-4 bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <span class="text-blue-800 text-lg mb-2 md:mb-0">{{ $trip->origin }} ➔ {{ $trip->destination }}</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-sm text-gray-600 bg-white px-3 py-1 rounded shadow-sm border">📅 {{ $trip->departure_time->format('Y-m-d H:i') }}</span>
                                    
                                    @if($trip->status->value === 'available' || $trip->status->value === 'full')
                                        <form action="{{ route('trips.complete', $trip) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إنهاء هذه الرحلة؟ (بمجرد إنهائها، سيتمكن الركاب من تقييمك).');" class="inline m-0 p-0">
                                            @csrf
                                            <button type="submit" class="text-sm bg-green-600 hover:bg-green-700 text-white px-4 py-1.5 rounded shadow-sm font-bold transition">إنهاء الرحلة ✔️</button>
                                        </form>
                                    @endif

                                    <a href="{{ route('trips.edit', $trip) }}" class="text-sm bg-yellow-400 hover:bg-yellow-500 text-yellow-900 px-4 py-1.5 rounded shadow-sm font-bold transition">تعديل</a>
                                    
                                    <form action="{{ route('trips.destroy', $trip) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الرحلة نهائياً؟ سيتم إلغاء جميع الحجوزات المرتبطة بشكل دائم.');" class="inline m-0 p-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded shadow-sm font-bold transition">حذف</button>
                                    </form>
                                </div>
                            </div>

                            <div class="mb-4 flex justify-between text-sm text-gray-600 px-2">
                                <span>💺 المقاعد المتبقية: <span class="font-bold text-blue-600">{{ $trip->available_seats }}</span></span>
                                <span>👥 إجمالي الطلبات: <span class="font-bold text-blue-600">{{ $trip->bookings->count() }}</span></span>
                            </div>

                            <h4 class="text-sm font-bold mt-4 mb-3 px-2 text-gray-700 border-r-4 border-blue-300 pr-2">طلبات الركاب لهذه الرحلة:</h4>
                            <div class="space-y-3">
                                @forelse($trip->bookings as $booking)
                                    <div class="flex justify-between items-center bg-white p-4 rounded-lg border shadow-sm hover:border-blue-200 transition">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-gray-800">
                                                {{ $booking->user->name }}
                                                @if($booking->is_package)
                                                    <span class="text-blue-600 ml-1 text-sm">📦 (طرد: {{ \Illuminate\Support\Str::limit($booking->package_description, 30) }})</span>
                                                @endif
                                                <span class="text-xs text-gray-500 ml-1">({{ $booking->seats_booked }} {{ $booking->is_package ? 'مساحة' : 'مقاعد' }})</span>
                                            </span>
                                            <span class="text-xs mt-1">
                                                الحالة:
                                                @if($booking->status->value === 'pending') <span class="bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded-full font-bold">قيد الانتظار</span>
                                                @elseif($booking->status->value === 'confirmed') <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-full font-bold">مؤكد</span>
                                                @else <span class="bg-red-100 text-red-800 px-2 py-0.5 rounded-full font-bold">ملغي</span> @endif
                                            </span>
                                        </div>

                                        <div class="flex gap-3">
                                            @if($booking->status->value === 'pending')
                                                <form action="{{ route('bookings.confirm', $booking) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg text-sm font-bold shadow-sm transition">تأكيد</button>
                                                </form>
                                            @endif
                                            @if($booking->status->value === 'pending' || $booking->status->value === 'confirmed')
                                                <form action="{{ route('bookings.cancel', $booking) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg text-sm font-bold shadow-sm transition">
                                                        {{ $booking->status->value === 'pending' ? 'رفض' : 'إلغاء' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-400 px-2 italic">لا توجد طلبات حجز لهذه الرحلة بعد.</p>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-10">
                            <p class="text-gray-500 mb-4">لم تقم بإضافة أي رحلات بعد.</p>
                            <a href="{{ route('trips.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold">أضف رحلتك الأولى الآن</a>
                        </div>
                    @endforelse
                </div>
            @endif

            <!-- ============================================ -->
            <!-- قسم المسافر: يظهر فقط إذا كان المستخدم مسافر -->
            <!-- ============================================ -->
            @if(Auth::user()->role === 'passenger')
                <div class="bg-white p-6 shadow sm:rounded-lg border-t-4 border-green-500">
                    <h3 class="text-lg font-bold mb-6 text-green-600 border-b pb-2">حجوزاتي كمسافر</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">الرحلة</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">السائق</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">الوقت</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">الحالة</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($bookedTrips as $booking)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 font-bold text-blue-600">
                                            {{ $booking->trip->origin }} ➔ {{ $booking->trip->destination }}
                                            @if($booking->is_package)
                                                <br><span class="text-xs text-gray-600 font-normal">📦 طرد: {{ \Illuminate\Support\Str::limit($booking->package_description, 50) }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-medium">{{ $booking->trip->driver->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $booking->trip->departure_time->format('Y-m-d H:i') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 text-xs font-bold rounded-full
                                                {{ $booking->status->value === 'confirmed' ? 'bg-green-100 text-green-800' :
                                                   ($booking->status->value === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                                {{ $booking->status->value === 'confirmed' ? 'مؤكد' : ($booking->status->value === 'cancelled' ? 'ملغي' : 'قيد الانتظار') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($booking->trip->status->value === 'completed' && $booking->status->value === 'confirmed')
                                                @if(!\App\Models\Review::where('passenger_id', Auth::id())->where('trip_id', $booking->trip_id)->exists())
                                                    <div x-data="{ openReview: false }">
                                                        <button @click="openReview = true" class="text-yellow-600 hover:text-yellow-900 font-bold bg-yellow-100 px-3 py-1 rounded">قَيِّم السائق ⭐️</button>
                                                        
                                                        <div x-show="openReview" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
                                                            <div @click.away="openReview = false" class="bg-white p-6 rounded-lg shadow-xl max-w-md w-full mx-4 whitespace-normal">

                                                                <h3 class="text-lg font-bold mb-4">تقييم رحلتك مع {{ $booking->trip->driver->name }}</h3>
                                                                <form action="{{ route('trips.review', $booking->trip) }}" method="POST">
                                                                    @csrf
                                                                    <div class="mb-4 text-right">
                                                                        <label class="block text-sm font-bold text-gray-700 mb-2">التقييم (من 1 إلى 5):</label>
                                                                        <select name="rating" class="w-full border-gray-300 rounded-md">
                                                                            <option value="5">⭐️⭐️⭐️⭐️⭐️ (ممتاز)</option>
                                                                            <option value="4">⭐️⭐️⭐️⭐️ (جيد جداً)</option>
                                                                            <option value="3">⭐️⭐️⭐️ (جيد)</option>
                                                                            <option value="2">⭐️⭐️ (مقبول)</option>
                                                                            <option value="1">⭐️ (سيء)</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="mb-4 text-right">
                                                                        <label class="block text-sm font-bold text-gray-700 mb-2">تعليق (اختياري):</label>
                                                                        <textarea name="comment" rows="3" class="w-full border-gray-300 rounded-md placeholder-gray-400 text-right" placeholder="كيف كانت رحلتك؟ وقيادة السائق؟"></textarea>
                                                                    </div>
                                                                    <div class="flex justify-end gap-2">
                                                                        <button type="button" @click="openReview = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded font-bold transition">إلغاء</button>
                                                                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-bold transition">إرسال التقييم</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-green-600 font-bold bg-green-50 px-3 py-1 rounded">تم التقييم ✔️</span>
                                                @endif
                                            @elseif($booking->status->value === 'pending' || $booking->status->value === 'confirmed')
                                                <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء الحجز؟');">
                                                    @csrf
                                                    <button type="submit" class="text-red-600 hover:text-red-900 font-bold bg-red-100 px-3 py-1 rounded">إلغاء الحجز</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                                            لم تقم بحجز أي رحلة بعد.

                                            <a href="{{ route('trips.index') }}" class="text-blue-600 font-bold underline mt-2 inline-block">ابحث عن رحلة الآن</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
