<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'origin',
        'destination',
        'departure_time',
        'available_seats',
        'price',
        'description',
        'status',
        'allows_packages',
        'package_price',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'status' => \App\Enums\TripStatus::class,
    ];

    public function driver()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
