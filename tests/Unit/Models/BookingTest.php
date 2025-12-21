<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Booking;
use App\Models\User;
use App\Models\Bus;
use App\Models\Seat;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function it_has_correct_fillable_attributes(): void
    {
        $booking = new Booking();

        $this->assertEquals([
            'user_id',
            'bus_id',
            'date_of_booking',
            'number_of_passengers',
            'payment_status',
        ], $booking->getFillable());
    }

    public function test_it_belongs_to_a_user(): void
    {
        $booking = Booking::factory()->create();

        $this->assertInstanceOf(User::class, $booking->user);
    }

    public function test_it_belongs_to_a_bus(): void
    {
        $booking = Booking::factory()->create();

        $this->assertInstanceOf(Bus::class, $booking->bus);
    }

    public function test_it_has_many_seats(): void
    {
        $booking = Booking::factory()->create();
        $seat = Seat::factory()->create([
            'bus_id' => $booking->bus_id,
        ]);

        $booking->seats()->attach($seat->id);

        $this->assertTrue($booking->seats->contains($seat));
    }

    public function test_it_uses_soft_deletes(): void
    {
        $booking = Booking::factory()->create();

        $booking->delete();

        $this->assertSoftDeleted($booking);
    }
}
