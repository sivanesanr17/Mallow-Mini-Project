<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create an admin user with manage users permission
     */
    protected function createAdmin(): User
    {
        $admin = User::factory()->create();

        $permission = Permission::firstOrCreate(['name' => 'manage users']);

        $admin->givePermissionTo($permission);

        return $admin;
    }

    public function test_user_list_page_can_be_accessed(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $response = $this->get(route('users.index'));

        $response->assertStatus(200);
    }

    public function test_user_can_be_created(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $response = $this->post(route('users.store'), [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'rakeshramanathan@gmail.com',
            'contact_number' => '9999999999',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'user',
        ]);

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'rakeshramanathan@gmail.com',
        ]);
    }

    public function test_edit_user_page_can_be_accessed(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create();

        $this->actingAs($admin);

        $response = $this->get(route('users.edit', $user));

        $response->assertStatus(200);
    }

    public function test_user_can_be_deleted(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create();

        $this->actingAs($admin);

        $response = $this->delete(route('users.destroy', $user));

        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_view_profile(): void
    {
        $role = Role::firstOrCreate(['name' => 'user']);

        $user = User::factory()->create();
        
        $user->assignRole($role);
        $this->actingAs($user);

        $response = $this->get(route('profile.show'));

        $response->assertStatus(200);
    }
}
