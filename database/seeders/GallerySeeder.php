<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a default album
        $album = Album::firstOrCreate(
            ['name' => 'General Gallery'],
            ['description' => 'General parish photos', 'is_active' => true]
        );

        $categories = ['masses_liturgy', 'events_celebrations', 'community_service', 'church_facilities', 'sacraments', 'youth_ministry'];
        $titles = [
            'Sunday Mass', 'Christmas Celebration', 'Easter Vigil', 'Youth Retreat', 'Community Service',
            'Baptism Ceremony', 'First Communion', 'Confirmation', 'Wedding', 'Funeral Mass',
            'Parish Picnic', 'Anniversary', 'Concert', 'Choir Performance', 'Prayer Meeting',
            'Bible Study', 'Catechism Class', 'Marriage Preparation', 'RCIA', 'Adoration',
            'Rosary Prayer', 'Novena', 'Pilgrimage', 'Mission Trip', 'Charity Drive',
            'Food Bank', 'Volunteer Day', 'Family Day', 'Children\'s Program', 'Senior Day',
            'Church Renovation', 'Building Project', 'Parish Council', 'Ministry Meeting',
            'Cultural Night', 'Sports Event', 'Art Exhibition', 'Book Club', 'Music Ministry',
            'Liturgical Dance', 'Vocation Day', 'Divine Mercy', 'Stations of the Cross',
            'Holy Hour', 'Vigil Service', 'Newcomers Welcome', 'Parish Anniversary',
            'Christmas Concert', 'Easter Celebration', 'Lenten Retreat', 'Summer Camp'
        ];
        $photographers = [
            'Parish Photography Team', 'Sr. Maria Santos', 'Social Action Ministry',
            'Fr. Juan dela Cruz', 'Parish Council', 'Religious Education Team',
            'Bishop Photography', 'Music Ministry', 'Building Committee', 'Liturgy Committee',
            'Youth Ministry', 'Parish Media Team', 'Volunteer Photographer'
        ];

        for ($i = 0; $i < 50; $i++) {
            $category = $categories[array_rand($categories)];
            $photoDate = Carbon::now()->subDays(rand(0, 730));
            $filename = 'gallery_' . uniqid() . '.jpg';
            
            // Create a placeholder image path (you can replace with actual images later)
            $imagePath = 'gallery/' . $filename;
            
            Gallery::create([
                'album_id' => $album->id,
                'title' => $titles[array_rand($titles)] . ' ' . $photoDate->format('Y'),
                'description' => fake()->paragraph(2),
                'image_path' => $imagePath,
                'category' => $category,
                'is_featured' => rand(0, 4) === 0, // 20% chance
                'is_active' => true,
                'photo_date' => $photoDate,
                'photographer' => rand(0, 1) ? $photographers[array_rand($photographers)] : null,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
