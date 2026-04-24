<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Review;
use App\Enums\TripStatus;

class ReviewController extends Controller
{
    public function store(Request $request, Trip $trip)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);

        // التحقق من أن الرحلة مكتملة
        if ($trip->status->value !== TripStatus::COMPLETED->value) {
            return back()->with('error', 'لا يمكنك تقييم هذه الرحلة لأنها لم تكتمل بعد.');
        }

        // التحقق من أن المستخدم كان راكباً في هذه الرحلة
        $hasBooked = $trip->bookings()->where('user_id', auth()->id())
                          ->where('status', \App\Enums\BookingStatus::CONFIRMED->value)
                          ->exists();

        if (!$hasBooked) {
            return back()->with('error', 'غير مصرح لك بتقييم هذه الرحلة.');
        }

        // التحقق من عدم التقييم مسبقاً
        $existingReview = Review::where('passenger_id', auth()->id())
                                ->where('trip_id', $trip->id)
                                ->exists();

        if ($existingReview) {
            return back()->with('error', 'لقد قمت بتقييم هذه الرحلة مسبقاً.');
        }

        Review::create([
            'passenger_id' => auth()->id(),
            'driver_id' => $trip->user_id,
            'trip_id' => $trip->id,
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'شكراً لك! تم إرسال تقييمك للسائق بنجاح.');
    }
}
