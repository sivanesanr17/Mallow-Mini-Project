<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Bus;
use App\Models\Seat;
use App\Models\Booking;
use App\Events\BookingCreated;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;

class BookingControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function createUser()
    {
        return User::factory()->create();
    }

    protected function createBusWithSeats(int $seatCount = 10): Bus
    {
        $bus = Bus::factory()->create();

        Seat::factory()
            ->count($seatCount)
            ->create(['bus_id' => $bus->id]);

        return $bus;
    }

    public function test_booking_list_page_can_be_accessed(): void
    {
        $user = User::factory()->create();

        $permission = Permission::firstOrCreate([
            'name' => 'manage bookings',
        ]);

        $user->givePermissionTo($permission);

        $this->actingAs($user);

        $response = $this->get(route('bookings.index'));

        $response->assertStatus(200);
    }

    public function test_my_bookings_page_can_be_accessed(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $response = $this->get(route('bookings.my'));

        $response->assertStatus(200);
    }

    public function test_seat_selection_page_can_be_accessed(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $bus = $this->createBusWithSeats();

        $response = $this->get(route('bookings.create', [
            'bus' => $bus->id,
            'date' => now()->toDateString(),
        ]));

        $response->assertStatus(200);
        $response->assertViewHas('seatChunks');
    }

    public function test_booking_can_be_created(): void
    {
        Event::fake();

        $user = $this->createUser();
        $this->actingAs($user);

        $bus = $this->createBusWithSeats();
        $seats = $bus->seats()->take(2)->pluck('id')->toArray();

        $response = $this->post(route('bookings.store'), [
            'bus_id' => $bus->id,
            'date_of_booking' => now()->toDateString(),
            'seats' => $seats,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'user_id' => $user->id,
            'bus_id' => $bus->id,
            'number_of_passengers' => 2,
            'payment_status' => 'paid',
        ]);

        Event::assertDispatched(BookingCreated::class);
    }

    public function test_booking_details_page_can_be_viewed(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $bus = $this->createBusWithSeats();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'bus_id' => $bus->id,
        ]);

        $response = $this->get(route('bookings.show', $booking->id));

        $response->assertStatus(200);
        $response->assertViewHas('booking');
    }

    public function test_booking_can_be_cancelled(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $bus = $this->createBusWithSeats();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'bus_id' => $bus->id,
        ]);

        $response = $this->delete(route('bookings.cancel', $booking->id));

        $response->assertRedirect();
        $this->assertSoftDeleted('bookings', [
            'id' => $booking->id,
        ]);
    }

    public function test_canceled_bookings_can_be_filtered(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $bus = $this->createBusWithSeats();

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'bus_id' => $bus->id,
        ]);

        $booking->delete();

        $response = $this->get(route('bookings.my', ['status' => 'canceled']));

        $response->assertStatus(200);
    }
}
