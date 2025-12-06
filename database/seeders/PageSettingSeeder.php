<?php

namespace Database\Seeders;

use App\Models\PageSetting;
use Illuminate\Database\Seeder;

class PageSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // About Page Settings
        $aboutSettings = [
            [
                'page' => 'about',
                'section' => 'hero',
                'key' => 'title',
                'value' => 'About Our Parish',
                'type' => 'text',
                'description' => 'Main title for the about page hero section',
                'sort_order' => 1,
            ],
            [
                'page' => 'about',
                'section' => 'hero',
                'key' => 'subtitle',
                'value' => 'Discover our history, mission, and the vibrant faith community that makes $churchInfo a spiritual home for all.',
                'type' => 'textarea',
                'description' => 'Subtitle/description for the about page hero section',
                'sort_order' => 2,
            ],
            [
                'page' => 'about',
                'section' => 'story',
                'key' => 'title',
                'value' => 'Our Story',
                'type' => 'text',
                'description' => 'Title for the parish story section',
                'sort_order' => 3,
            ],
            [
                'page' => 'about',
                'section' => 'story',
                'key' => 'content',
                'value' => '$churchInfo was established in 1985 with a simple yet profound mission: to create a welcoming community where faith, hope, and love flourish. What began as a small gathering of faithful families has grown into a vibrant parish serving over 1,200 members.',
                'type' => 'rich_text',
                'description' => 'Main content for the parish story section',
                'sort_order' => 4,
            ],
            [
                'page' => 'about',
                'section' => 'mission',
                'key' => 'title',
                'value' => 'Our Mission',
                'type' => 'text',
                'description' => 'Mission section title',
                'sort_order' => 5,
            ],
            [
                'page' => 'about',
                'section' => 'mission',
                'key' => 'content',
                'value' => 'To proclaim the Gospel of Jesus Christ through worship, education, and service, fostering a community where all people can experience God\'s love, grow in faith, and serve others with compassion and justice.',
                'type' => 'rich_text',
                'description' => 'Mission statement content',
                'sort_order' => 6,
            ],
            [
                'page' => 'about',
                'section' => 'vision',
                'key' => 'title',
                'value' => 'Our Vision',
                'type' => 'text',
                'description' => 'Vision section title',
                'sort_order' => 7,
            ],
            [
                'page' => 'about',
                'section' => 'vision',
                'key' => 'content',
                'value' => 'To be a beacon of hope and transformation in our community, where every person experiences the joy of belonging to God\'s family and is empowered to live out their faith through acts of love and service.',
                'type' => 'rich_text',
                'description' => 'Vision statement content',
                'sort_order' => 8,
            ],
            [
                'page' => 'about',
                'section' => 'statistics',
                'key' => 'founded_year',
                'value' => '1985',
                'type' => 'text',
                'description' => 'Year the parish was founded',
                'sort_order' => 9,
            ],
            [
                'page' => 'about',
                'section' => 'statistics',
                'key' => 'members_count',
                'value' => '1200',
                'type' => 'integer',
                'description' => 'Current number of parish members',
                'sort_order' => 10,
            ],
            [
                'page' => 'about',
                'section' => 'statistics',
                'key' => 'years_of_service',
                'value' => '35',
                'type' => 'integer',
                'description' => 'Years of service to the community',
                'sort_order' => 11,
            ],
        ];

        // Contact Page Settings
        $contactSettings = [
            [
                'page' => 'contact',
                'section' => 'hero',
                'key' => 'title',
                'value' => 'Get in Touch',
                'type' => 'text',
                'description' => 'Main title for the contact page hero section',
                'sort_order' => 1,
            ],
            [
                'page' => 'contact',
                'section' => 'hero',
                'key' => 'subtitle',
                'value' => 'We\'re here to serve you and answer any questions you may have. Reach out to us anytime.',
                'type' => 'textarea',
                'description' => 'Subtitle for the contact page hero section',
                'sort_order' => 2,
            ],
            [
                'page' => 'contact',
                'section' => 'office_hours',
                'key' => 'monday_friday',
                'value' => '8:00 AM - 5:00 PM',
                'type' => 'text',
                'description' => 'Office hours for Monday through Friday',
                'sort_order' => 3,
            ],
            [
                'page' => 'contact',
                'section' => 'office_hours',
                'key' => 'saturday',
                'value' => '8:00 AM - 12:00 PM',
                'type' => 'text',
                'description' => 'Office hours for Saturday',
                'sort_order' => 4,
            ],
            [
                'page' => 'contact',
                'section' => 'office_hours',
                'key' => 'sunday',
                'value' => 'After Masses',
                'type' => 'text',
                'description' => 'Office hours for Sunday',
                'sort_order' => 5,
            ],
            [
                'page' => 'contact',
                'section' => 'emergency',
                'key' => 'phone',
                'value' => '+63 917 123 4567',
                'type' => 'text',
                'description' => 'Emergency contact phone number',
                'sort_order' => 6,
            ],
            [
                'page' => 'contact',
                'section' => 'emergency',
                'key' => 'description',
                'value' => 'For urgent pastoral care and last rites',
                'type' => 'text',
                'description' => 'Description of emergency contact services',
                'sort_order' => 7,
            ],
            [
                'page' => 'contact',
                'section' => 'directions',
                'key' => 'by_car',
                'value' => 'From Manila: Take SLEX, exit at Dasmariñas. Follow signs to Juanito R. Remulla Senior Road. The church is located along the main road with ample parking available.',
                'type' => 'textarea',
                'description' => 'Directions by car',
                'sort_order' => 8,
            ],
            [
                'page' => 'contact',
                'section' => 'directions',
                'key' => 'by_public_transport',
                'value' => 'Take a bus bound for Dasmariñas from Baclaran or Pasay. Alight at Dasmariñas City Hall, then take a jeepney or tricycle to the church along Juanito R. Remulla Senior Road.',
                'type' => 'textarea',
                'description' => 'Directions by public transport',
                'sort_order' => 9,
            ],
            [
                'page' => 'contact',
                'section' => 'landmarks',
                'key' => 'nearby_places',
                'value' => '["Near Dasmariñas City Hall", "Across from SM City Dasmariñas", "Close to De La Salle University-Dasmariñas"]',
                'type' => 'json',
                'description' => 'Array of nearby landmarks',
                'sort_order' => 10,
            ],
        ];

        // Insert all settings
        foreach (array_merge($aboutSettings, $contactSettings) as $setting) {
            PageSetting::create($setting);
        }
    }
}
