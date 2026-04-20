<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Trip;
use App\Models\Booking;

class AdminController extends Controller
{
    // الصفحة الرئيسية للوحة التحكم (البطاقات الثلاث)
    public function index()
    {
        $stats = [
            'users_count' => User::count(),
            'trips_count' => Trip::count(),
            'bookings_count' => Booking::count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    // صفحة إدارة المستخدمين
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // صفحة إدارة الرحلات
    public function trips()
    {
        $trips = Trip::with('driver')->latest()->paginate(10);
        return view('admin.trips.index', compact('trips'));
    }

    // صفحة إدارة الحجوزات
    public function bookings()
    {
        $bookings = Booking::with(['user', 'trip'])->latest()->paginate(10);
        return view('admin.bookings.index', compact('bookings'));
    }

    // دالة حذف المستخدم
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) return back()->with('error', 'لا يمكنك حذف نفسك!');
        $user->delete();
        return back()->with('success', 'تم حذف المستخدم.');
    }

    // دالة حذف الرحلة
    public function destroyTrip(Trip $trip)
    {
        $trip->delete();
        return back()->with('success', 'تم حذف الرحلة.');
    }
}
