<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Trip;
use App\Enums\TripStatus;

class ExpireTrips extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trips:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark trips that have passed their departure time as completed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredTripsCount = Trip::where('departure_time', '<', now())
            ->whereIn('status', [TripStatus::AVAILABLE->value, TripStatus::FULL->value])
            ->update(['status' => TripStatus::COMPLETED->value]);

        $this->info("Successfully expired {$expiredTripsCount} trips.");
    }
}
