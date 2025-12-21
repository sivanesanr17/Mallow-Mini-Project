<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Bus;
use App\Services\SeatGeneratorService;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Event;
use App\Events\BusCancelled;

class BusControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper to create an admin user with manage buses permission.
     */
    protected function createAdmin()
    {
        $user = User::factory()->create();

        $permission = Permission::firstOrCreate(['name' => 'manage buses']);
        $user->givePermissionTo($permission);

        return $user;
    }

    public function test_bus_list_page_can_be_accessed()
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $response = $this->get(route('buses.index'));
        $response->assertStatus(200);
    }

    public function test_create_bus_page_can_be_accessed()
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $response = $this->get(route('buses.create'));
        $response->assertStatus(200);
    }

    public function test_bus_can_be_created()
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $seatService = $this->mock(SeatGeneratorService::class);
        $seatService->shouldReceive('generateSeats')->once();

        $response = $this->post(route('buses.store'), [
            'bus_name' => 'Test Bus',
            'bus_type' => 'AC',
            'origin' => 'Madurai',
            'destination' => 'Dindigul',
            'departure_time' => '10:00',
            'arrival_time' => '15:00',
            'price_per_seat' => 500,
            'total_seats' => 40,
        ]);

        $response->assertRedirect(route('buses.index'));

        $this->assertDatabaseHas('buses', [
            'bus_name' => 'Test Bus',
        ]);
    }

    public function test_edit_bus_page_can_be_accessed()
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $bus = Bus::factory()->create();

        $response = $this->get(route('buses.edit', $bus));
        $response->assertStatus(200);
    }

    public function test_bus_can_be_updated()
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $bus = Bus::factory()->create([
            'total_seats' => 40
        ]);

        $seatService = $this->mock(SeatGeneratorService::class);
        $seatService->shouldReceive('generateAdditionalSeats')->once();
        $seatService->shouldReceive('removeExtraSeats')->never();

        $response = $this->put(route('buses.update', $bus), [
            'bus_name' => 'Updated Bus',
            'bus_type' => 'Non-AC',
            'origin' => 'Madurai',
            'destination' => 'Dindigul',
            'departure_time' => '12:00',
            'arrival_time' => '18:00',
            'price_per_seat' => 600,
            'total_seats' => 50,
        ]);

        $response->assertRedirect(route('buses.index'));

        $this->assertDatabaseHas('buses', [
            'bus_name' => 'Updated Bus',
            'total_seats' => 50,
        ]);
    }

    public function test_bus_can_be_deleted()
    {
        Event::fake(); 

        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $bus = Bus::factory()->create();

        $response = $this->delete(route('buses.destroy', $bus));

        $response->assertRedirect(route('buses.index'));

        $this->assertDatabaseMissing('buses', [
            'id' => $bus->id,
        ]);

        Event::assertDispatched(BusCancelled::class);
    }
}
