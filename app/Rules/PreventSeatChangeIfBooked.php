<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\Seat;

class PreventSeatChangeIfBooked implements ValidationRule
{
    protected $bus;

    public function __construct($bus)
    {
        $this->bus = $bus;
    }

    /**
     * Run the validation rule.
     *
     * @param string $attribute
     * @param mixed $value
     * @param \Closure(string): void $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $hasBookedSeats = Seat::where('bus_id', $this->bus->id)
            ->whereHas('bookings') 
            ->exists();

        if ($hasBookedSeats && $value != $this->bus->total_seats) {
            $fail('Booking has already started for this bus. You cannot change the seat count.');
        }
    }
}
