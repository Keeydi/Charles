<?php

namespace Database\Seeders;

use App\Models\ChurchInfo;
use Illuminate\Database\Seeder;

class ChurchInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ChurchInfo::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Saint Paul Parish Church',
                'address' => 'Juanito R. Remulla Senior Rd, Dasmariñas, 4114 Cavite',
                'phone' => '+63 46 416 2345',
                'email' => 'contact@saintpaulparish.ph',
                'priest_name' => 'Fr. Juan dela Cruz',
                'priest_bio' => 'Fr. Juan has been serving our parish community for over 15 years. He is dedicated to pastoral care and community outreach programs. He holds a Master\'s degree in Theology from the University of Santo Tomas.',
                'about_us' => 'Saint Paul Parish Church has been serving the faithful community of Dasmariñas, Cavite since 1985. We are committed to spreading God\'s love through worship, fellowship, and service to our neighbors. Our parish offers various sacraments, religious education programs, and community outreach initiatives.',
                'contact_info' => json_encode([
                    'office_hours' => [
                        'Monday to Friday' => '8:00 AM - 5:00 PM',
                        'Saturday' => '8:00 AM - 12:00 PM',
                        'Sunday' => 'After Mass until 12:00 PM',
                    ],
                    'emergency_contact' => '+63 917 123 4567',
                    'social_media' => [
                        'facebook' => 'OurLadyPerpetualHelpDasmarinas',
                        'instagram' => '@olphdasmarinas',
                    ],
                ]),
                'carousel_images' => json_encode([
                    [
                        'url' => '/images/church-exterior.jpg',
                        'caption' => 'Our Beautiful Church Exterior',
                        'alt' => 'Church building with bell tower',
                    ],
                    [
                        'url' => '/images/church-interior.jpg',
                        'caption' => 'Sacred Interior Space',
                        'alt' => 'Church altar and pews',
                    ],
                    [
                        'url' => '/images/community-gathering.jpg',
                        'caption' => 'Community Fellowship',
                        'alt' => 'Parish community gathering',
                    ],
                ]),
            ]
        );
    }
}
