<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Bus;
use App\Models\Booking;
use App\Models\Seat;

class BusTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_has_correct_fillable_attributes(): void
    {
        $bus = new Bus();

        $this->assertEquals([
            'bus_name',
            'bus_type',
            'origin',
            'destination',
            'departure_time',
            'arrival_time',
            'price_per_seat',
            'total_seats',
        ], $bus->getFillable());
    }

    public function test_it_has_many_bookings(): void
    {
        $bus = Bus::factory()->create();

        $booking = Booking::factory()->create([
            'bus_id' => $bus->id,
        ]);

        $this->assertTrue($bus->bookings->contains($booking));
    }

    public function test_it_has_many_seats(): void
    {
        $bus = Bus::factory()->create();

        $seat = Seat::factory()->create([
            'bus_id' => $bus->id,
        ]);

        $this->assertTrue($bus->seats->contains($seat));
    }
}
