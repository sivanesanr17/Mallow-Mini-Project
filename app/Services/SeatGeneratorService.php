<?php

namespace App\Services;

use App\Models\Bus;

class SeatGeneratorService
{
    /**
     * Generate all seats for a newly created bus.
     */
    public function generateSeats(Bus $bus): void
    {
        $totalSeats = $bus->total_seats;

        $rowLetter = 'A';
        $seatNumber = 1;

        for ($i = 1; $i <= $totalSeats; $i++) {

            $seat_label = $rowLetter . $seatNumber;

            $bus->seats()->create([
                'seat_number' => $seat_label,
            ]);

            $seatNumber++;

            if ($seatNumber > 9) {
                $seatNumber = 1;
                $rowLetter = chr(ord($rowLetter) + 1);
            }
        }
    }

    /**
     * Generate additional seats when bus capacity increases.
     * This method continues seat labeling based on the last existing seat.
     */
    public function generateAdditionalSeats(Bus $bus, int $newCount): void
    {
        $lastSeat = $bus->seats()
            ->orderBy('id', 'desc')
            ->first();

        if ($lastSeat) {
            $rowLetter = substr($lastSeat->seat_number, 0, 1);
            $seatNumber = (int) substr($lastSeat->seat_number, 1);
        } else {
            $rowLetter = 'A';
            $seatNumber = 0;
        }

        $existingSeats = $bus->seats()->count();

        for ($i = $existingSeats + 1; $i <= $newCount; $i++) {

            $seatNumber++;

            if ($seatNumber > 9) {
                $seatNumber = 1;
                $rowLetter = chr(ord($rowLetter) + 1);
            }

            $bus->seats()->create([
                'seat_number' => $rowLetter . $seatNumber,
            ]);
        }
    }


    /**
     * Remove extra seats when bus capacity is reduced.
     * Seats are removed in reverse creation order (last seats first).
     */
    public function removeExtraSeats(Bus $bus, int $newSeatCount): void
    {
        $seats = $bus->seats()
            ->orderBy('id', 'asc')
            ->get();

        $totalSeats = $seats->count();
        $toRemoveCount = $totalSeats - $newSeatCount;

        if ($toRemoveCount <= 0) {
            return; 
        }

        $removed = 0;
        foreach ($seats->reverse() as $seat) {
            if ($removed >= $toRemoveCount) break;
            $seat->delete();
            $removed++;
        }
    }
}
