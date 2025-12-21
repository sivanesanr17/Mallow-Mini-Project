<?php

namespace App\Services;

use App\Models\Bus;
use App\Models\Booking;

class SeatAvailabilityService
{
    /**
     * Mark seats as booked for a given bus and date.
     */
    public function markBookedSeats(Bus $bus, string $date): Bus
    {
        $bus->load('seats');

        $bookedSeatIds = Booking::where('bus_id', $bus->id)
            ->where('date_of_booking', $date)
            ->with('seats:id')
            ->get()
            ->pluck('seats.*.id')
            ->flatten()
            ->unique()
            ->toArray();

        foreach ($bus->seats as $seat) {
            $seat->is_booked = in_array($seat->id, $bookedSeatIds);
        }

        return $bus;
    }
}
