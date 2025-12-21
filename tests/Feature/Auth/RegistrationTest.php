<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_can_be_accessed(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Register');
    }

    public function test_user_can_register_with_valid_data(): void
    {
        $response = $this->post('/register', [
            'first_name' => 'Rakesh',
            'last_name' => 'Ramanathan',
            'email' => 'rakeshramanathan@gmail.com',
            'contact_number' => '9876543210',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/');

        $this->assertDatabaseHas('users', [
            'email' => 'rakeshramanathan@gmail.com',
        ]);

        $user = User::where('email', 'rakeshramanathan@gmail.com')->first();
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_registration_fails_with_invalid_data(): void
    {
        $response = $this->post('/register', [
            'first_name' => '',
            'last_name' => '',
            'email' => 'not-an-email',
            'contact_number' => '123',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors([
            'first_name',
            'last_name',
            'email',
            'contact_number',
            'password',
        ]);
    }
}
