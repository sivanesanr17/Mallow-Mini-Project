<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bus>
 */
class BusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bus_name' => $this->faker->company,
            'bus_type' => 'AC',
            'origin' => 'Chennai',
            'destination' => 'Bangalore',
            'departure_time' => '18:00',
            'arrival_time' => '22:00',
            'price_per_seat' => 500.00,
            'total_seats' => 40,
        ];
    }
}
