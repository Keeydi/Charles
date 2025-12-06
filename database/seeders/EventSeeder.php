<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['liturgical', 'community', 'youth_ministry', 'special_events'];
        $locations = ['Main Church', 'Parish Hall', 'Youth Center', 'Retreat Center', 'Parish Grounds', 'Community Center'];
        $titles = [
            'Sunday Mass', 'Bible Study', 'Youth Gathering', 'Community Service', 'Prayer Meeting',
            'Choir Practice', 'Catechism Class', 'Marriage Preparation', 'Baptism Ceremony', 'Confirmation',
            'First Communion', 'Easter Celebration', 'Christmas Mass', 'Lenten Retreat', 'Adoration',
            'Rosary Prayer', 'Novena', 'Charity Drive', 'Food Bank', 'Volunteer Day',
            'Parish Picnic', 'Anniversary Celebration', 'Concert', 'Workshop', 'Seminar',
            'Youth Camp', 'Family Day', 'Outreach Program', 'Mission Trip', 'Pilgrimage',
            'Vocation Day', 'Ministry Meeting', 'Council Meeting', 'Fundraising Event', 'Cultural Night',
            'Sports Day', 'Art Exhibition', 'Book Club', 'Music Ministry', 'Liturgical Dance',
            'Children\'s Program', 'Senior Citizens Day', 'Newcomers Welcome', 'Baptism Class', 'RCIA',
            'Marriage Enrichment', 'Divine Mercy', 'Stations of the Cross', 'Holy Hour', 'Vigil'
        ];

        for ($i = 0; $i < 50; $i++) {
            $category = $categories[array_rand($categories)];
            $requiresRegistration = rand(0, 1);
            $isPast = rand(0, 1);
            
            $eventDate = $isPast 
                ? Carbon::now()->subDays(rand(1, 730))
                : Carbon::now()->addDays(rand(1, 365));
            
            Event::create([
                'title' => $titles[array_rand($titles)] . ' ' . ($eventDate->year),
                'description' => 'Join us for this special event. ' . fake()->paragraph(3),
                'category' => $category,
                'event_date' => $eventDate->format('Y-m-d'),
                'event_time' => fake()->time('H:i:s'),
                'location' => $locations[array_rand($locations)],
                'is_featured' => rand(0, 4) === 0, // 20% chance
                'is_active' => true,
                'requires_registration' => $requiresRegistration,
                'max_participants' => $requiresRegistration ? rand(20, 100) : null,
                'registration_fee' => $requiresRegistration && rand(0, 1) ? rand(100, 2000) : null,
                'additional_info' => rand(0, 1) ? fake()->paragraph(2) : null,
            ]);
        }
    }
}
