<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['urgent', 'mass_schedule', 'events', 'general', 'ministry', 'sacraments'];
        $priorities = ['high', 'medium', 'low'];
        $authors = [
            'Father Michael Rodriguez', 'Sister Mary Catherine', 'Deacon James Thompson',
            'Parish Administrator', 'Parish Events Committee', 'Social Action Committee',
            'Youth Ministry Team', 'Liturgy Committee', 'Music Ministry', 'Facilities Management'
        ];
        $titles = [
            'Mass Schedule Update', 'Christmas Celebration', 'Youth Ministry Registration',
            'Baptism Preparation', 'Food Drive Campaign', 'Building Maintenance',
            'Emergency Contact Update', 'Volunteer Needed', 'Prayer Meeting',
            'Community Service', 'Charity Event', 'Parish Picnic', 'Concert Night',
            'Workshop Series', 'Retreat Program', 'Bible Study', 'Choir Practice',
            'Catechism Class', 'Marriage Preparation', 'First Communion',
            'Confirmation Ceremony', 'Easter Celebration', 'Lenten Program',
            'Adoration Schedule', 'Rosary Prayer', 'Novena', 'Pilgrimage',
            'Mission Trip', 'Vocation Day', 'Ministry Meeting', 'Fundraising',
            'Cultural Event', 'Sports Day', 'Art Exhibition', 'Book Club',
            'Children\'s Program', 'Senior Citizens Day', 'Newcomers Welcome',
            'RCIA Program', 'Marriage Enrichment', 'Divine Mercy', 'Holy Hour',
            'Vigil Service', 'Stations of the Cross', 'Parish Council Meeting',
            'Annual Report', 'Financial Update', 'Building Project', 'Renovation Notice'
        ];

        for ($i = 0; $i < 50; $i++) {
            $category = $categories[array_rand($categories)];
            $priority = $priorities[array_rand($priorities)];
            $hasExpiry = rand(0, 1);
            $announcementDate = Carbon::now()->subDays(rand(0, 60));
            
            Announcement::create([
                'title' => $titles[array_rand($titles)],
                'content' => '<p>' . fake()->paragraph(5) . '</p><p><strong>Details:</strong></p><ul><li>' . fake()->sentence() . '</li><li>' . fake()->sentence() . '</li><li>' . fake()->sentence() . '</li></ul><p>' . fake()->paragraph(2) . '</p>',
                'excerpt' => fake()->sentence(15),
                'category' => $category,
                'priority' => $priority,
                'is_active' => true,
                'is_featured' => rand(0, 4) === 0, // 20% chance
                'author' => $authors[array_rand($authors)],
                'announcement_date' => $announcementDate,
                'expires_at' => $hasExpiry ? $announcementDate->copy()->addDays(rand(7, 90)) : null,
                'tags' => json_encode([fake()->word(), fake()->word(), fake()->word()]),
                'sort_order' => $i,
            ]);
        }
    }
}
