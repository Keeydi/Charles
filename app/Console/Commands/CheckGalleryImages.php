<?php

namespace App\Console\Commands;

use App\Models\Gallery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CheckGalleryImages extends Command
{
    protected $signature = 'gallery:check-images';
    protected $description = 'Check gallery images and their paths';

    public function handle()
    {
        $galleries = Gallery::take(5)->get();
        
        if ($galleries->isEmpty()) {
            $this->error('No galleries found in database.');
            return;
        }

        $this->info("Found {$galleries->count()} galleries. Checking images...\n");

        $headers = ['ID', 'Title', 'Image Path', 'Image URL', 'File Exists', 'Storage Link'];
        $rows = [];

        foreach ($galleries as $gallery) {
            $imagePath = $gallery->image_path;
            $imageUrl = $gallery->image_url;
            
            // Check if file exists in storage
            $fileExists = $imagePath && Storage::disk('public')->exists($imagePath);
            
            // Check if storage link exists
            $storageLinkExists = is_link(public_path('storage')) || is_dir(public_path('storage'));

            $rows[] = [
                $gallery->id,
                $gallery->title,
                $imagePath ?: 'NULL',
                $imageUrl ?: 'NULL',
                $fileExists ? 'YES' : 'NO',
                $storageLinkExists ? 'YES' : 'NO',
            ];
        }

        $this->table($headers, $rows);

        // Additional checks
        $this->info("\nAdditional Information:");
        $this->line("Storage path: " . storage_path('app/public'));
        $this->line("Public storage link: " . public_path('storage'));
        $this->line("Gallery directory exists: " . (is_dir(storage_path('app/public/gallery')) ? 'YES' : 'NO'));
        
        if (is_dir(storage_path('app/public/gallery'))) {
            $files = Storage::disk('public')->files('gallery');
            $this->line("Files in gallery directory: " . count($files));
            if (count($files) > 0) {
                $this->line("Sample files:");
                foreach (array_slice($files, 0, 3) as $file) {
                    $this->line("  - " . $file);
                }
            }
        }
    }
}
