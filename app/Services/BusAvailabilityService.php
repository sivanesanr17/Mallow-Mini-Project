<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Bus;

class BusAvailabilityService
{
    /**
     * Responsible for calculating and attaching availability-related
     * information to Bus objects, such as remaining seats and booking eligibility.
     */
    public function enrich(Bus $bus, Carbon $travelDate, Carbon $now): Bus
    {
        $bus->remaining_seats = $bus->total_seats - $bus->booked_seats_count;

        $departureDateTime = Carbon::parse(
            $travelDate->format('Y-m-d') . ' ' . $bus->departure_time,
            'Asia/Kolkata'
        );

        $bus->can_book = $departureDateTime->gt($now);

        return $bus;
    }
}
