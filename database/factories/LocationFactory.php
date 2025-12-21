<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    /**
     * Define the model's default state.
     * (Created to test)
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'state' => $this->faker->state(),
            'name' => $this->faker->city(),
        ];
    }
}
