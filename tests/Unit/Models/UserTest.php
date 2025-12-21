<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Booking;
use App\Mail\ResetPasswordMail;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_has_correct_fillable_attributes(): void
    {
        $user = new User();

        $this->assertEquals([
            'first_name',
            'last_name',
            'email',
            'contact_number',
            'password',
        ], $user->getFillable());
    }

    public function test_it_has_many_bookings(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->assertTrue($user->bookings->contains($booking));
    }
}
