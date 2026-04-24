<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Booking;

class BookingStatusUpdated extends Notification
{
    use Queueable;

    public $booking;
    public $statusMessage;

    /**
     * Create a new notification instance.
     */
    public function __construct(Booking $booking, string $statusMessage)
    {
        $this->booking = $booking;
        $this->statusMessage = $statusMessage;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'trip_id' => $this->booking->trip_id,
            'driver_name' => $this->booking->trip->driver->name,
            'message' => 'قام السائق ' . $this->booking->trip->driver->name . ' بـ ' . $this->statusMessage . ' طلب حجزك.',
            'url' => route('trips.my')
        ];
    }
}
