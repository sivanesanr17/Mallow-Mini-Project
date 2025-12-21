<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Seat;
use App\Models\Bus;
use App\Models\Booking;

class SeatTest extends TestCase
{
    use RefreshDatabase;

    public function it_has_correct_fillable_attributes(): void
    {
        $seat = new Seat();

        $this->assertEquals([
            'bus_id',
            'seat_number',
            'status',
        ], $seat->getFillable());
    }

    public function it_belongs_to_a_bus(): void
    {
        $seat = Seat::factory()->create();

        $this->assertInstanceOf(Bus::class, $seat->bus);
    }

    public function it_belongs_to_many_bookings(): void
    {
        $seat = Seat::factory()->create();
        $booking = Booking::factory()->create([
            'bus_id' => $seat->bus_id,
        ]);

        $booking->seats()->attach($seat->id);

        $this->assertTrue($seat->bookings->contains($booking));
    }
}
