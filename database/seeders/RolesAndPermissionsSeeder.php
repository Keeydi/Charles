<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Parishioner permissions
            'view_bookings',
            'create_bookings',
            'update_own_bookings',
            'cancel_own_bookings',
            'view_inventory',
            'view_mass_schedules',
            'view_church_info',

            // Staff permissions
            'manage_bookings',
            'accept_bookings',
            'reject_bookings',
            'reschedule_bookings',
            'view_all_bookings',
            'manage_inventory',
            'update_inventory_stock',
            'view_inventory_reports',
            'record_payments',
            'generate_receipts',

            // Admin permissions
            'manage_parishioners',
            'archive_parishioners',
            'restore_parishioners',
            'manage_church_info',
            'manage_mass_schedules',
            'manage_sacrament_configs',
            'view_financial_reports',
            'export_reports',
            'manage_roles',

            // Super Admin permissions
            'full_system_access',
            'manage_system_settings',
            'manage_users',
            'view_audit_logs',
            'backup_system',
            'restore_system',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdminRole = Role::updateOrCreate(['name' => 'super_admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        $adminRole = Role::updateOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo([
            'view_bookings', 'create_bookings', 'update_own_bookings', 'cancel_own_bookings',
            'view_inventory', 'view_mass_schedules', 'view_church_info',
            'manage_bookings', 'accept_bookings', 'reject_bookings', 'reschedule_bookings',
            'view_all_bookings', 'manage_inventory', 'update_inventory_stock',
            'view_inventory_reports', 'record_payments', 'generate_receipts',
            'manage_parishioners', 'archive_parishioners', 'restore_parishioners',
            'manage_church_info', 'manage_mass_schedules', 'manage_sacrament_configs',
            'view_financial_reports', 'export_reports', 'manage_roles',
        ]);

        $staffRole = Role::updateOrCreate(['name' => 'staff']);
        $staffRole->givePermissionTo([
            'view_bookings', 'view_inventory', 'view_mass_schedules', 'view_church_info',
            'manage_bookings', 'accept_bookings', 'reject_bookings', 'reschedule_bookings',
            'view_all_bookings', 'manage_inventory', 'update_inventory_stock',
            'view_inventory_reports', 'record_payments', 'generate_receipts',
        ]);

        $parishionerRole = Role::updateOrCreate(['name' => 'parishioner']);
        $parishionerRole->givePermissionTo([
            'view_bookings', 'create_bookings', 'update_own_bookings', 'cancel_own_bookings',
            'view_inventory', 'view_mass_schedules', 'view_church_info',
        ]);
    }
}
