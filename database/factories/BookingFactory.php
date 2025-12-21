<?php

namespace Database\Factories;
use App\Models\User;
use App\Models\Bus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'bus_id' => Bus::factory(),
            'date_of_booking' => $this->faker->date(),
            'number_of_passengers' => $this->faker->numberBetween(1, 5),
            'payment_status' => 'paid',
        ];
    }
}
