<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles and permissions first
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Create or update super admin user
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@ourladyofperpetualhelp.ph'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('changeme'),
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->assignRole('super_admin');

        // Create or update admin user
        $admin = User::updateOrCreate(
            ['email' => 'parishadmin@ourladyofperpetualhelp.ph'],
            [
                'name' => 'Parish Administrator',
                'password' => Hash::make('changeme'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Seed church data and parishioners
        $this->call([
            ChurchInfoSeeder::class,
            MassScheduleSeeder::class,
            SacramentConfigSeeder::class,
            InventorySeeder::class,
            ParishionerSeeder::class,
            EventSeeder::class,
            AnnouncementSeeder::class,
            GallerySeeder::class,
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('📧 Super Admin Email: admin@ourladyofperpetualhelp.ph');
        $this->command->info('🔑 Super Admin Password: changeme');
        $this->command->info('📧 Admin Email: parishadmin@ourladyofperpetualhelp.ph');
        $this->command->info('🔑 Admin Password: changeme');
        $this->command->info('👤 Test Parishioner (Karl) Email: darnaylakarl@gmail.com');
        $this->command->info('🔑 Test Parishioner (Karl) Password: changeme');
    }
}
