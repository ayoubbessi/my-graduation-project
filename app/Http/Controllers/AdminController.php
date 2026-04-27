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

        // إحصائيات حالات الرحلات
        $tripStatuses = Trip::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // أكثر 5 مدن انطلاق نشاطاً
        $topOrigins = Trip::selectRaw('origin, count(*) as count')
            ->groupBy('origin')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->pluck('count', 'origin')
            ->toArray();

        return view('admin.dashboard', compact('stats', 'tripStatuses', 'topOrigins'));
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
        
        // 1. حذف جميع حجوزات هذا المستخدم (كمسافر) لتجنب الأخطاء
        Booking::where('user_id', $user->id)->delete();

        // 2. جلب جميع رحلات هذا المستخدم (كسائق) وحذف حجوزات الركاب المرتبطة بها ثم حذف الرحلة
        $userTrips = Trip::where('user_id', $user->id)->get();
        foreach ($userTrips as $trip) {
            $trip->bookings()->delete();
            $trip->delete();
        }

        // 3. أخيراً يتم حذف المستخدم بشكل آمن
        $user->delete();
        
        return back()->with('success', 'تم حذف المستخدم وجميع بياناته بنجاح.');
    }

    // دالة حذف الرحلة
    public function destroyTrip(Trip $trip)
    {
        // حذف الحجوزات المرتبطة بهذه الرحلة أولاً لتفادي أخطاء قواعد البيانات
        $trip->bookings()->delete();
        $trip->delete();
        
        return back()->with('success', 'تم حذف الرحلة مع الحجوزات المرتبطة بها.');
    }
}
