<?php

namespace Database\Seeders;

use App\Models\Parishioner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ParishionerSeeder extends Seeder
{
    public function run(): void
    {
        // Keep existing test accounts
        $testAccounts = [
            [
                'email' => 'darnaylakarl@gmail.com',
                'first_name' => 'Karl',
                'last_name' => 'Darnayla',
                'phone' => '+63 900 000 0000',
                'address' => 'Test Address',
                'date_of_birth' => '1998-01-01',
                'is_taga_langkaan' => true,
            ],
            [
                'email' => 'juan@example.com',
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'phone' => '+63 917 123 4567',
                'address' => '123 Sample St, Dasmariñas, Cavite',
                'date_of_birth' => '1990-01-15',
                'is_taga_langkaan' => true,
            ],
            [
                'email' => 'maria@example.com',
                'first_name' => 'Maria',
                'last_name' => 'Santos',
                'phone' => '+63 917 765 4321',
                'address' => '456 Sample Ave, Dasmariñas, Cavite',
                'date_of_birth' => '1985-03-20',
                'is_taga_langkaan' => false,
            ],
            [
                'email' => 'pedro@example.com',
                'first_name' => 'Pedro',
                'last_name' => 'Garcia',
                'phone' => '+63 917 888 9999',
                'address' => '789 Sample Rd, Dasmariñas, Cavite',
                'date_of_birth' => '1992-07-10',
                'is_taga_langkaan' => true,
            ],
        ];

        foreach ($testAccounts as $account) {
            Parishioner::updateOrCreate(
                ['email' => $account['email']],
                array_merge($account, [
                    'password' => Hash::make('changeme'),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ])
            );
        }

        // Generate 46 more parishioners (50 total)
        $firstNames = ['Maria', 'Juan', 'Jose', 'Pedro', 'Ana', 'Carlos', 'Rosa', 'Miguel', 'Carmen', 'Antonio', 'Elena', 'Francisco', 'Isabel', 'Manuel', 'Rosa', 'Luis', 'Patricia', 'Roberto', 'Laura', 'Fernando'];
        $lastNames = ['Dela Cruz', 'Santos', 'Reyes', 'Garcia', 'Ramos', 'Mendoza', 'Torres', 'Fernandez', 'Lopez', 'Gonzales', 'Villanueva', 'Cruz', 'Bautista', 'Aquino', 'Rivera', 'Castro', 'Morales', 'Ocampo', 'Dizon', 'Alvarez'];
        $streets = ['Rizal St', 'Bonifacio Ave', 'Aguinaldo Blvd', 'Mabini St', 'Luna St', 'Burgos Ave', 'Jacinto St', 'Pilar St', 'Katipunan Ave', 'Recto St'];
        $barangays = ['Area 1', 'Area 2', 'Area 3', 'Area 4', 'Area 5', 'Area 6', 'Area 7', 'Area 8', 'Area 9', 'Area 10'];
        $cities = ['Dasmariñas', 'Bacoor', 'Imus', 'General Trias', 'Rosario', 'Noveleta', 'Kawit', 'Cavite City'];

        for ($i = 0; $i < 46; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            $email = strtolower($firstName . '.' . $lastName . '.' . $i . '@example.com');
            $email = str_replace(' ', '', $email);
            
            Parishioner::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'phone' => '+63 9' . rand(10, 99) . ' ' . rand(100, 999) . ' ' . rand(1000, 9999),
                'address' => rand(1, 999) . ' ' . $streets[array_rand($streets)] . ', ' . $barangays[array_rand($barangays)] . ', ' . $cities[array_rand($cities)] . ', Cavite',
                'date_of_birth' => fake()->dateTimeBetween('-80 years', '-18 years')->format('Y-m-d'),
                'password' => Hash::make('changeme'),
                'is_taga_langkaan' => rand(0, 1) === 1,
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }
    }
}
