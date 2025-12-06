<?php

namespace Tests\Feature\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateUserWithRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_user_can_be_assigned_admin_role(): void
    {
        $user = User::factory()->create();

        $user->syncRoles(['admin']);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('staff'));
    }

    public function test_user_with_admin_role_has_required_permissions(): void
    {
        $user = User::factory()->create();

        $user->syncRoles(['admin']);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertTrue($user->hasPermissionTo('manage_parishioners'));
        $this->assertTrue($user->hasPermissionTo('manage_roles'));
        $this->assertTrue($user->hasPermissionTo('manage_church_info'));
    }
}
