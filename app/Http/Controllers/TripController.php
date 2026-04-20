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

        $trips = $query->with('driver')->latest()->paginate(10);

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

        Booking::create([
            'user_id' => Auth::id(),
            'trip_id' => $trip->id,
            'seats_booked' => 1,
            'status' => 'pending',
        ]);

        $trip->decrement('available_seats');
        if ($trip->available_seats == 0) {
            $trip->update(['status' => 'full']);
        }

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

    $booking->update(['status' => 'confirmed']);
    return back()->with('success', 'تم تأكيد الحجز بنجاح!');
}

public function cancelBooking(Booking $booking)
{
    if ($booking->trip->user_id !== auth()->id()) {
        return back()->with('error', 'غير مصرح لك بهذا الإجراء.');
    }

    // إذا ألغى السائق الحجز، نعيد المقعد للرحلة
    $booking->trip->increment('available_seats');
    $booking->update(['status' => 'cancelled']);

    return back()->with('success', 'تم إلغاء الحجز.');
}

}
