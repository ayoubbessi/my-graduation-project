<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::where('status', 'available')
            ->where('departure_time', '>', now());

        if ($request->has('origin')) {
            $query->where('origin', 'like', '%' . $request->origin . '%');
        }

        if ($request->has('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        // تحميل تفاصيل السائق مع التحقق من الحجوزات السابقة للمستخدم الحالي لمنع التكرار
        $trips = $query->with(['driver', 'bookings' => function ($q) {
            $q->where('user_id', auth()->id())->whereIn('status', ['pending', 'confirmed']);
        }])->latest()->paginate(10);

        return view('trips.index', compact('trips'));
    }

    public function create()
    {
        return view('trips.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'departure_time' => 'required|date|after:now',
            'available_seats' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        Trip::create($validated);

        return redirect()->route('trips.index')->with('success', 'تمت إضافة الرحلة بنجاح!');
    }

    public function edit(Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            return redirect()->route('trips.my')->with('error', 'غير مصرح لك بتعديل هذه الرحلة!');
        }
        return view('trips.edit', compact('trip'));
    }

    public function update(Request $request, Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            return redirect()->route('trips.my')->with('error', 'غير مصرح لك بتعديل هذه الرحلة!');
        }

        $validated = $request->validate([
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'departure_time' => 'required|date|after:now',
            'available_seats' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $trip->update($validated);

        return redirect()->route('trips.my')->with('success', 'تم تعديل تفاصيل الرحلة بنجاح!');
    }

    public function destroy(Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            return redirect()->route('trips.my')->with('error', 'غير مصرح لك بحذف هذه الرحلة!');
        }

        // حذف الحجوزات المرتبطة أولاً لتجنب خطأ قاعدة البيانات (إذا لم يكن هناك Cascade)
        $trip->bookings()->delete();
        $trip->delete();

        return redirect()->route('trips.my')->with('success', 'تم حذف الرحلة بالكامل.');
    }

    public function show(Trip $trip)
    {
        $trip->load('driver', 'bookings.user');
        return view('trips.show', compact('trip'));
    }

    public function book(Request $request, Trip $trip)
    {
        if ($trip->user_id === Auth::id()) {
            return back()->with('error', 'لا يمكنك حجز رحلتك الخاصة!');
        }

        if ($trip->available_seats <= 0) {
            return back()->with('error', 'عذراً، لا توجد مقاعد شاغرة!');
        }

        // التحقق من أن المستخدم لم يقم بحجز هذه الرحلة مسبقاً
        $existingBooking = Booking::where('user_id', Auth::id())
            ->where('trip_id', $trip->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingBooking) {
            return back()->with('error', 'لقد قمت بطلب حجز لهذه الرحلة مسبقاً!');
        }

        Booking::create([
            'user_id' => Auth::id(),
            'trip_id' => $trip->id,
            'seats_booked' => 1,
            'status' => 'pending',
        ]);

        return back()->with('success', 'تم طلب الحجز بنجاح! بانتظار تأكيد السائق.');

    }
    public function myTrips()
{
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    // الرحلات التي أضافها المستخدم كسائق
    $drivingTrips = Trip::where('user_id', $user->id)
        ->with(['bookings.user'])
        ->latest()
        ->get();

    // الرحلات التي حجزها المستخدم
    $bookedTrips = Booking::where('user_id', $user->id)
        ->with(['trip.driver'])
        ->latest()
        ->get();

    return view('trips.my-trips', [
        'drivingTrips' => $drivingTrips,
        'bookedTrips' => $bookedTrips
    ]);
}
public function confirmBooking(Booking $booking)
{
    // التأكد أن الشخص الذي يضغط هو صاحب الرحلة (السائق)
    if ($booking->trip->user_id !== auth()->id()) {
        return back()->with('error', 'غير مصرح لك بهذا الإجراء.');
    }

    // تجنب تأكيد حجز تم تأكيده مسبقاً
    if ($booking->status !== 'pending') {
         return back()->with('error', 'تمت معالجة هذا الحجز مسبقاً.');
    }

    // التحقق من أن عدد المقاعد المتاحة يكفي
    if ($booking->trip->available_seats < $booking->seats_booked) {
        return back()->with('error', 'لا توجد مقاعد كافية لتأكيد هذا الحجز.');
    }

    // خصم المقاعد فقط عند التأكيد
    $booking->trip->decrement('available_seats', $booking->seats_booked);

    // إذا نفدت المقاعد نغلق الرحلة تلقائياً
    if ($booking->trip->available_seats == 0) {
        $booking->trip->update(['status' => 'full']);
    }

    $booking->update(['status' => 'confirmed']);
    return back()->with('success', 'تم تأكيد الحجز بنجاح!');
}

public function cancelBooking(Booking $booking)
{
    // السماح لكل من (الراكب صاحب الحجز) أو (السائق صاحب الرحلة) بإلغاء الحجز
    if (auth()->id() !== $booking->user_id && auth()->id() !== $booking->trip->user_id) {
        return back()->with('error', 'غير مصرح لك بهذا الإجراء.');
    }

    // إذا كان الحجز مؤكداً مسبقاً وألغاه السائق أو الراكب، نعيد المقعد للرحلة
    if ($booking->status === 'confirmed') {
        $booking->trip->increment('available_seats', $booking->seats_booked);

        // نعيد حالة الرحلة لمتاحة إذا كانت مغلقة
        if ($booking->trip->status === 'full') {
            $booking->trip->update(['status' => 'available']);
        }
    }

    $booking->update(['status' => 'cancelled']);

    return back()->with('success', 'تم رفض/إلغاء الحجز.');
}

}
