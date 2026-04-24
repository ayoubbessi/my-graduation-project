<?php

namespace App\Enums;

enum TripStatus: string
{
    case AVAILABLE = 'available';
    case FULL = 'full';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
}
