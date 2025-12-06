<?php

namespace Database\Seeders;

use App\Models\MassSchedule;
use Illuminate\Database\Seeder;

class MassScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schedules = [
            // Weekday Masses
            [
                'day_of_week' => 'Tuesday',
                'time' => '16:45:00',
                'type' => 'Regular',
                'description' => 'Regular weekday mass',
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Wednesday',
                'time' => '16:45:00',
                'type' => 'Regular',
                'description' => 'Regular weekday mass',
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Thursday',
                'time' => '16:45:00',
                'type' => 'Regular',
                'description' => 'Regular weekday mass',
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Friday',
                'time' => '16:45:00',
                'type' => 'Regular',
                'description' => 'Regular weekday mass',
                'is_active' => true,
            ],

            // Saturday Masses
            [
                'day_of_week' => 'Saturday',
                'time' => '08:00:00',
                'type' => 'First Sunday',
                'description' => 'First Saturday of the month',
                'is_active' => true,
            ],

            // Sunday Masses
            [
                'day_of_week' => 'Sunday',
                'time' => '06:00:00',
                'type' => 'Regular',
                'description' => 'Early morning mass',
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Sunday',
                'time' => '08:00:00',
                'type' => 'Regular',
                'description' => 'Morning mass',
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Sunday',
                'time' => '09:30:00',
                'type' => 'Regular',
                'description' => 'Family mass',
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Sunday',
                'time' => '16:30:00',
                'type' => 'Regular',
                'description' => 'Afternoon mass',
                'is_active' => true,
            ],
            [
                'day_of_week' => 'Sunday',
                'time' => '18:00:00',
                'type' => 'Regular',
                'description' => 'Evening mass',
                'is_active' => true,
            ],
        ];

        foreach ($schedules as $schedule) {
            MassSchedule::updateOrCreate(
                [
                    'day_of_week' => $schedule['day_of_week'],
                    'time' => $schedule['time'],
                ],
                $schedule
            );
        }
    }
}
