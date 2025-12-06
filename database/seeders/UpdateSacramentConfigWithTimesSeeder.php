<?php

namespace Database\Seeders;

use App\Models\SacramentConfig;
use Illuminate\Database\Seeder;

class UpdateSacramentConfigWithTimesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sacramentConfigs = [
            'binyag' => [
                'available_times' => [
                    ['time' => '09:00', 'label' => 'Saturday 9:00 AM', 'is_available' => true],
                    ['time' => '10:30', 'label' => 'Sunday 10:30 AM', 'is_available' => true],
                ],
                'allowed_days' => ['0', '6'], // Sunday and Saturday only
            ],
            'first_communion' => [
                'available_times' => [
                    ['time' => '09:00', 'label' => 'Morning Service', 'is_available' => true],
                    ['time' => '11:00', 'label' => 'Late Morning Service', 'is_available' => true],
                    ['time' => '14:00', 'label' => 'Afternoon Service', 'is_available' => true],
                ],
                'allowed_days' => ['0'], // Sunday only
            ],
            'confirmation' => [
                'available_times' => [
                    ['time' => '09:00', 'label' => 'Morning Service', 'is_available' => true],
                    ['time' => '11:00', 'label' => 'Late Morning Service', 'is_available' => true],
                    ['time' => '14:00', 'label' => 'Afternoon Service', 'is_available' => true],
                ],
                'allowed_days' => ['0'], // Sunday only
            ],
            'confession' => [
                'available_times' => [
                    ['time' => '08:00', 'label' => 'Morning Session', 'is_available' => true],
                    ['time' => '10:00', 'label' => 'Late Morning Session', 'is_available' => true],
                    ['time' => '14:00', 'label' => 'Afternoon Session', 'is_available' => true],
                    ['time' => '16:00', 'label' => 'Evening Session', 'is_available' => true],
                ],
                'allowed_days' => ['0', '2', '3', '4', '5', '6'], // alldayes except Monday
            ],
            'wedding' => [
                'available_times' => [
                    ['time' => '09:00', 'label' => 'Morning Ceremony (9:00 AM - 12:00 PM)', 'is_available' => true],
                    ['time' => '14:00', 'label' => 'Afternoon Ceremony (2:00 PM - 5:00 PM)', 'is_available' => true],
                ],
                'allowed_days' => ['0', '2', '3', '4', '5', '6'], // All days except Monday
            ],
            'pagpapahid_ng_langis' => [
                'available_times' => [
                    ['time' => '09:00', 'label' => 'Morning Service', 'is_available' => true],
                    ['time' => '11:00', 'label' => 'Late Morning Service', 'is_available' => true],
                    ['time' => '14:00', 'label' => 'Afternoon Service', 'is_available' => true],
                    ['time' => '16:00', 'label' => 'Evening Service', 'is_available' => true],
                ],
                'allowed_days' => ['0', '2', '3', '4', '5', '6'], // alldayes except Monday
            ],
        ];

        foreach ($sacramentConfigs as $sacramentType => $config) {
            SacramentConfig::where('sacrament_type', $sacramentType)
                ->update([
                    'available_times' => $config['available_times'],
                    'allowed_days' => $config['allowed_days'],
                ]);
        }

        $this->command->info('Updated sacrament configs with available time slots and allowed days.');
    }
}
