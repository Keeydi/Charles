<?php

namespace Tests\Feature\Filament;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class EditUserWithRolesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_super_admin_role_exists(): void
    {
        $role = Role::where('name', 'super_admin')->first();
        $this->assertNotNull($role);
        $this->assertEquals('super_admin', $role->name);
    }

    public function test_admin_role_exists(): void
    {
        $role = Role::where('name', 'admin')->first();
        $this->assertNotNull($role);
        $this->assertEquals('admin', $role->name);
    }

    public function test_parishioner_role_exists(): void
    {
        $role = Role::where('name', 'parishioner')->first();
        $this->assertNotNull($role);
        $this->assertEquals('parishioner', $role->name);
    }

    public function test_can_assign_super_admin_role_to_user(): void
    {
        $user = User::factory()->create();
        $superAdminRole = Role::where('name', 'super_admin')->first();

        $user->syncRoles([$superAdminRole]);

        $this->assertTrue($user->hasRole('super_admin'));
        $this->assertDatabaseHas('model_has_roles', [
            'model_id' => $user->id,
            'role_id' => $superAdminRole->id,
        ]);
    }

    public function test_can_assign_admin_role_to_user(): void
    {
        $user = User::factory()->create();
        $adminRole = Role::where('name', 'admin')->first();

        $user->syncRoles([$adminRole]);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertDatabaseHas('model_has_roles', [
            'model_id' => $user->id,
            'role_id' => $adminRole->id,
        ]);
    }

    public function test_can_assign_parishioner_role_to_user(): void
    {
        $user = User::factory()->create();
        $parishionerRole = Role::where('name', 'parishioner')->first();

        $user->syncRoles([$parishionerRole]);

        $this->assertTrue($user->hasRole('parishioner'));
        $this->assertDatabaseHas('model_has_roles', [
            'model_id' => $user->id,
            'role_id' => $parishionerRole->id,
        ]);
    }

    public function test_can_change_user_role(): void
    {
        $user = User::factory()->create();
        $adminRole = Role::where('name', 'admin')->first();
        $parishionerRole = Role::where('name', 'parishioner')->first();

        $user->syncRoles([$adminRole]);
        $this->assertTrue($user->hasRole('admin'));

        $user->syncRoles([$parishionerRole]);
        $this->assertFalse($user->hasRole('admin'));
        $this->assertTrue($user->hasRole('parishioner'));
    }
}
