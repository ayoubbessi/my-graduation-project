<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreTripRequest;
use App\Http\Requests\UpdateTripRequest;
use App\Notifications\BookingRequested;
use App\Notifications\BookingStatusUpdated;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::where('status', \App\Enums\TripStatus::AVAILABLE->value)
            ->where('departure_time', '>', now());

        if ($request->filled('origin')) {
            $query->where('origin', 'like', '%' . $request->origin . '%');
        }

        if ($request->filled('destination')) {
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

    public function store(StoreTripRequest $request)
    {
        $validated = $request->validated();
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

    public function update(UpdateTripRequest $request, Trip $trip)
    {
        // تم نقل التحقق من الصلاحيات و الـ validation إلى UpdateTripRequest

        $trip->update($request->validated());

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

        $request->validate([
            'seats_booked' => 'required|integer|min:1|max:' . $trip->available_seats,
            'is_package' => 'nullable|boolean',
            'package_description' => 'required_if:is_package,1|nullable|string|max:1000',
        ], [
            'package_description.required_if' => 'يرجى كتابة وصف للطرد الذي تود إرساله.',
        ]);

        if ($trip->available_seats < $request->seats_booked) {
            return back()->with('error', 'عذراً، المساحة/المقاعد المتاحة لا تكفي!');
        }

        // التحقق من أن المستخدم لم يقم بحجز هذه الرحلة مسبقاً (إلا إذا كان يسمح بحجوزات متعددة، لكننا سنتركه كما هو)
        $existingBooking = Booking::where('user_id', Auth::id())
            ->where('trip_id', $trip->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingBooking) {
            return back()->with('error', 'لقد قمت بطلب حجز لهذه الرحلة مسبقاً!');
        }

        DB::transaction(function () use ($trip, $request) {
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'trip_id' => $trip->id,
                'seats_booked' => $request->seats_booked,
                'status' => 'pending',
                'is_package' => $request->boolean('is_package'),
                'package_description' => $request->boolean('is_package') ? $request->package_description : null,
            ]);

            // إرسال إشعار للسائق
            $trip->driver->notify(new BookingRequested($booking));
        });

        $msg = $request->boolean('is_package') ? 'تم طلب إرسال الطرد بنجاح! بانتظار تأكيد السائق.' : 'تم طلب الحجز بنجاح! بانتظار تأكيد السائق.';
        return back()->with('success', $msg);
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
        if ($booking->trip->user_id !== auth()->id()) {
            return back()->with('error', 'غير مصرح لك بهذا الإجراء.');
        }

        if ($booking->status->value !== 'pending') {
             return back()->with('error', 'تمت معالجة هذا الحجز مسبقاً.');
        }

        if ($booking->trip->available_seats < $booking->seats_booked) {
            return back()->with('error', 'لا توجد مقاعد كافية لتأكيد هذا الحجز.');
        }

        DB::transaction(function () use ($booking) {
            $booking->trip->decrement('available_seats', $booking->seats_booked);

            if ($booking->trip->available_seats == 0) {
                $booking->trip->update(['status' => 'full']);
            }

            $booking->update(['status' => 'confirmed']);

            // إرسال إشعار للراكب
            $booking->user->notify(new BookingStatusUpdated($booking, 'تأكيد'));
        });

        return back()->with('success', 'تم تأكيد الحجز بنجاح!');
    }

    public function cancelBooking(Booking $booking)
    {
        if (auth()->id() !== $booking->user_id && auth()->id() !== $booking->trip->user_id) {
            return back()->with('error', 'غير مصرح لك بهذا الإجراء.');
        }

        DB::transaction(function () use ($booking) {
            if ($booking->status->value === 'confirmed') {
                $booking->trip->increment('available_seats', $booking->seats_booked);

                if ($booking->trip->status->value === 'full') {
                    $booking->trip->update(['status' => 'available']);
                }
            }

            $booking->update(['status' => 'cancelled']);

            if (auth()->id() === $booking->trip->user_id) {
                $booking->user->notify(new BookingStatusUpdated($booking, 'رفض/إلغاء'));
            }
        });

        return back()->with('success', 'تم رفض/إلغاء الحجز.');
    }

    public function complete(Trip $trip)
    {
        if ($trip->user_id !== auth()->id()) {
            abort(403);
        }

        if ($trip->status->value !== \App\Enums\TripStatus::AVAILABLE->value && $trip->status->value !== \App\Enums\TripStatus::FULL->value) {
            return back()->with('error', 'لا يمكن إنهاء هذه الرحلة في حالتها الحالية.');
        }

        $trip->update(['status' => \App\Enums\TripStatus::COMPLETED->value]);

        return back()->with('success', 'تم تعيين الرحلة كمكتملة بنجاح.');
    }
}
