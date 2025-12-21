<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function actingAsAdmin()
    {
        $user = User::factory()->create();

        $permission = Permission::firstOrCreate(['name' => 'manage roles']);
        $user->givePermissionTo($permission);

        $this->actingAs($user);

        return $user;
    }

    public function test_role_index_page_can_be_accessed(): void
    {
        $this->actingAsAdmin();

        Role::create(['name' => 'Admin']);

        $response = $this->get(route('roles.index'));

        $response->assertStatus(200);
        $response->assertViewIs('roles.index');
        $response->assertViewHas('roles');
        $response->assertSee('Admin');
    }

    public function test_create_role_page_can_be_accessed(): void
    {
        $this->actingAsAdmin();

        Permission::create(['name' => 'manage bookings']);

        $response = $this->get(route('roles.create'));

        $response->assertStatus(200);
        $response->assertViewIs('roles.create');
        $response->assertViewHas('permissions');
    }

    public function test_role_can_be_created_with_permissions(): void
    {
        $this->actingAsAdmin();

        $permission = Permission::create(['name' => 'manage bookings']);

        $response = $this->post(route('roles.store'), [
            'name' => 'Booking Manager',
            'permissions' => [$permission->id],
        ]);

        $response->assertRedirect(route('roles.index'));

        $this->assertDatabaseHas('roles', [
            'name' => 'Booking Manager',
        ]);

        $this->assertDatabaseHas('role_has_permissions', [
            'permission_id' => $permission->id,
        ]);
    }

    public function test_edit_role_page_can_be_accessed(): void
    {
        $this->actingAsAdmin();

        $role = Role::create(['name' => 'Moderator']);
        Permission::create(['name' => 'manage users']);

        $response = $this->get(route('roles.edit', $role));

        $response->assertStatus(200);
        $response->assertViewIs('roles.edit');
        $response->assertViewHas(['role', 'permissions']);
    }

    public function test_role_can_be_updated(): void
    {
        $this->actingAsAdmin();

        $role = Role::create(['name' => 'Old Role']);
        $permission = Permission::create(['name' => 'manage buses']);

        $response = $this->put(route('roles.update', $role), [
            'name' => 'Updated Role',
            'permissions' => [$permission->id],
        ]);

        $response->assertRedirect(route('roles.index'));

        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'Updated Role',
        ]);
    }

    public function test_role_can_be_deleted(): void
    {
        $this->actingAsAdmin();

        $role = Role::create(['name' => 'Temporary Role']);

        $response = $this->delete(route('roles.destroy', $role));

        $response->assertRedirect(route('roles.index'));

        $this->assertDatabaseMissing('roles', [
            'id' => $role->id,
        ]);
    }
}
