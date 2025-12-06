<?php

namespace Database\Seeders;

use App\Models\SacramentConfig;
use Illuminate\Database\Seeder;

class SacramentConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $configs = [
            [
                'sacrament_type' => 'binyag',
                'display_name' => 'Binyag (Baptism)',
                'pricing' => [
                    'saturday' => 500.00,
                    'sunday' => null, // Donation
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'Birth Certificate',
                    'Baptismal Certificate (if applicable)',
                    'Ninong/Ninang Requirements (1 pair)',
                    'Pre-baptismal Seminar Certificate',
                ],
                'description' => 'Baptism is the first sacrament of initiation into the Catholic Church.',
                'booking_policies' => [
                    'min_days_before_cancel' => 30,
                    'min_days_before_reschedule' => 30,
                    'advance_booking_days' => 14,
                    'max_future_booking_months' => 6,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'first_communion',
                'display_name' => 'First Communion',
                'pricing' => [
                    'amount' => null, // Donation
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'Baptismal Certificate',
                    'First Communion Class Completion Certificate',
                    'Birth Certificate',
                ],
                'description' => 'First Holy Communion is a Catholic ceremony where children receive the Eucharist for the first time.',
                'booking_policies' => [
                    'min_days_before_cancel' => 7,
                    'min_days_before_reschedule' => 7,
                    'advance_booking_days' => 30,
                    'scheduled_only' => true,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'confirmation',
                'display_name' => 'Confirmation',
                'pricing' => [
                    'amount' => 200.00,
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'Baptismal Certificate',
                    'First Communion Certificate',
                    'Confirmation Class Completion Certificate',
                    'Birth Certificate',
                ],
                'description' => 'Confirmation is a sacrament that completes the process of initiation into the Catholic Church.',
                'booking_policies' => [
                    'min_days_before_cancel' => 7,
                    'min_days_before_reschedule' => 7,
                    'advance_booking_days' => 30,
                    'scheduled_only' => true,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'confession',
                'display_name' => 'Confession',
                'pricing' => [
                    'amount' => null, // No fee
                    'currency' => 'PHP',
                ],
                'required_documents' => [],
                'description' => 'Confession is the sacrament of reconciliation with God.',
                'booking_policies' => [
                    'min_days_before_cancel' => 0,
                    'min_days_before_reschedule' => 0,
                    'advance_booking_days' => 1,
                    'flexible_scheduling' => true,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'wedding',
                'display_name' => 'Wedding',
                'pricing' => [
                    'both_taga_langkaan' => 3000.00,
                    'one_taga_langkaan' => 4000.00,
                    'both_not_taga_langkaan' => 5000.00,
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'Baptismal Certificate (both parties)',
                    'Confirmation Certificate (both parties)',
                    'Birth Certificate (both parties)',
                    'CENOMAR',
                    'Marriage License',
                    'Pre-Cana Seminar Certificate',
                    'Sponsors List (Ninong/Ninang)',
                ],
                'description' => 'Wedding is the sacrament of matrimony between two baptized persons.',
                'booking_policies' => [
                    'min_days_before_cancel' => 60,
                    'min_days_before_reschedule' => 60,
                    'advance_booking_days' => 90,
                    'max_future_booking_months' => 12,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'pagpapahid_ng_langis',
                'display_name' => 'Pagpapahid ng Langis',
                'pricing' => [
                    'amount' => null, // No fee
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'Medical Certificate (if available)',
                    'Family Request Letter',
                ],
                'description' => 'Anointing of the Sick is a sacrament for those who are seriously ill or dying.',
                'booking_policies' => [
                    'min_days_before_cancel' => 0,
                    'min_days_before_reschedule' => 0,
                    'advance_booking_days' => 1,
                    'emergency_available' => true,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'house_blessing',
                'display_name' => 'House Blessing',
                'pricing' => [
                    'amount' => 500.00,
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'House Address',
                    'Requested Date and Time',
                ],
                'description' => 'House Blessing is a service where the priest blesses a new home or apartment.',
                'booking_policies' => [
                    'min_days_before_cancel' => 7,
                    'min_days_before_reschedule' => 7,
                    'advance_booking_days' => 7,
                    'max_future_booking_months' => 3,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'car_blessing',
                'display_name' => 'Car Blessing',
                'pricing' => [
                    'amount' => 300.00,
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'Car Plate Number',
                    'Requested Date and Time',
                ],
                'description' => 'Car Blessing is a service where the priest blesses a vehicle for safe travels.',
                'booking_policies' => [
                    'min_days_before_cancel' => 7,
                    'min_days_before_reschedule' => 7,
                    'advance_booking_days' => 7,
                    'max_future_booking_months' => 3,
                ],
                'is_active' => true,
            ],
            [
                'sacrament_type' => 'funeral',
                'display_name' => 'Funeral',
                'pricing' => [
                    'amount' => null, // Donation
                    'currency' => 'PHP',
                ],
                'required_documents' => [
                    'Death Certificate',
                    'Funeral Service Details',
                ],
                'description' => 'Funeral Mass is a Catholic service for the deceased with prayers and blessings.',
                'booking_policies' => [
                    'min_days_before_cancel' => 0,
                    'min_days_before_reschedule' => 0,
                    'advance_booking_days' => 0,
                    'emergency_available' => true,
                ],
                'is_active' => true,
            ],
        ];

        foreach ($configs as $config) {
            SacramentConfig::updateOrCreate(
                ['sacrament_type' => $config['sacrament_type']],
                $config
            );
        }
    }
}
