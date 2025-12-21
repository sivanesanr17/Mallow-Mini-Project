<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Location;

class LocationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_location_index_page_can_be_accessed(): void
    {
        Location::factory()->create(['name' => 'Madurai']);
        Location::factory()->create(['name' => 'Chennai']);

        $response = $this->get(route('locations.index'));

        $response->assertStatus(200);
        $response->assertViewIs('locations.index');
        $response->assertViewHas('locations');

        $response->assertSee('Chennai');
        $response->assertSee('Madurai');
    }
}
