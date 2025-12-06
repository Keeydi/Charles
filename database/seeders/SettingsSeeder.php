<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Outerweb\Settings\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultSettings = [
            // General Settings
            'general.app_name' => 'Church Management System',
            'general.app_url' => config('app.url'),
            'general.app_description' => 'A comprehensive church management system',
            'general.maintenance_mode' => false,

            // Church Information
            'church.name' => 'Our Lady of Peace Church',
            'church.address' => '123 Main Street, Langkaan, Dasmarinas, Cavite',
            'church.phone' => '+63 46 123 4567',
            'church.email' => 'info@ourladyofpeace.church',
            'church.priest' => 'Fr. John Doe',
            'church.mission' => 'To serve God and the community through faith, love, and service.',

            // Sacrament Configuration
            'sacraments.booking_advance_days' => 7,
            'sacraments.max_booking_months' => 12,
            'sacraments.require_payment' => true,
            'sacraments.auto_approve_bookings' => false,
            'sacraments.default_booking_fee' => 500,

            // Email Configuration
            'email.mail_from_address' => config('mail.from.address') ?? 'noreply@church.local',
            'email.mail_from_name' => config('mail.from.name') ?? 'Church Management',
            'email.send_booking_confirmations' => true,
            'email.send_booking_reminders' => true,
            'email.reminder_days_before' => 3,

            // About Page Content
            'about.hero_title' => 'About Our Parish',
            'about.hero_subtitle' => 'Discover our history, mission, and the vibrant faith community that makes $churchInfo a spiritual home for all.',
            'about.founded_year' => 1985,
            'about.members_count' => 1200,
            'about.years_of_service' => 39,
            'about.story_title' => 'Our Story',
            'about.story_content' => '$churchInfo was established in 1985 with a simple yet profound mission: to create a welcoming community where faith, hope, and love flourish. What began as a small gathering of faithful families has grown into a vibrant parish serving over 1,200 members.',
            'about.mission_title' => 'Our Mission',
            'about.mission_content' => 'To proclaim the Gospel of Jesus Christ through worship, education, and service, fostering a community where all people can experience God\'s love, grow in faith, and serve others with compassion and justice.',
            'about.vision_title' => 'Our Vision',
            'about.vision_content' => 'To be a beacon of hope and transformation in our community, where every person experiences the joy of belonging to God\'s family and is empowered to live out their faith through acts of love and service.',

            // Story Image
            'about.story_image_1' => null,

            // Our Priests Section
            'about.priests_title' => 'Our Priests',
            'about.priests_subtitle' => 'Dedicated servants called to guide and support our parish community',
            'about.priests' => [
                [
                    'name' => 'Fr. Juan dela Cruz',
                    'title' => 'Parish Priest',
                    'image' => null,
                    'bio' => 'Leading our parish with wisdom, compassion, and devotion to God\'s calling for over 15 years.',
                ],
                [
                    'name' => 'Fr. Michael Santos',
                    'title' => 'Associate Pastor',
                    'image' => null,
                    'bio' => 'Supporting our parish ministries and youth programs with enthusiasm and dedication.',
                ],
            ],

            // Contact Page Content
            'contact.hero_title' => 'Contact Us',
            'contact.hero_subtitle' => 'We\'d love to hear from you. Get in touch with our parish community.',
            'contact.office_hours_weekday' => '8:00 AM - 5:00 PM',
            'contact.office_hours_saturday' => '8:00 AM - 12:00 PM',
            'contact.office_hours_sunday' => '7:00 AM - 12:00 PM',
            'contact.emergency_title' => 'Emergency Contact',
            'contact.emergency_description' => 'For urgent pastoral care or emergencies outside office hours:',
            'contact.emergency_phone' => '+63 917 123 4567',
            'contact.emergency_email' => 'emergency@ourladyofperpetualhelp.ph',
            'contact.directions_title' => 'How to Find Us',
            'contact.directions_by_car' => 'From Manila: Take CAVITEX to Dasmariñas Exit. Follow Aguinaldo Highway south for 5km. Turn right at Juanito R. Remulla Senior Rd. The church is 1km ahead on your left.',
            'contact.directions_public_transport' => 'Take a bus to Dasmariñas from Baclaran or Lawton. Alight at Dasmariñas Public Market. Take a jeepney or tricycle to Juanito R. Remulla Senior Rd. The church is a 5-minute walk from the road.',
            'contact.directions_landmarks' => 'Near De La Salle University Dasmariñas, SM City Dasmariñas, and Dasmariñas City Hall. Look for the distinctive bell tower and large cross.',
            'contact.facebook_url' => 'https://facebook.com/ourladyofperpetualhelp',
            'contact.youtube_url' => 'https://youtube.com/@ourladyofperpetualhelp',

            // Appearance & Branding
            'appearance.theme_color' => 'amber',
            'appearance.dark_mode_enabled' => false,
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
