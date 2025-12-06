<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

echo "Fixing gallery images...\n\n";

// Get all tmp files
$tmpFiles = Storage::disk('public')->files('livewire-tmp');
echo "Found " . count($tmpFiles) . " files in livewire-tmp\n\n";

// Get broken galleries
$brokenGalleries = Gallery::where(function($query) {
    $query->where('image_path', 'like', '%\\%')
          ->orWhere('image_path', 'like', '%Temp%')
          ->orWhere('image_path', 'like', '%tmp%')
          ->orWhere('image_path', 'like', '%C:/%');
})->orderBy('id')->get();

echo "Found " . $brokenGalleries->count() . " galleries with broken paths\n\n";

$fixed = 0;
$fileIndex = 0;

foreach ($brokenGalleries as $gallery) {
    echo "Gallery ID: {$gallery->id} - Title: {$gallery->title}\n";
    echo "  Current path: {$gallery->image_path}\n";
    
    if ($fileIndex < count($tmpFiles)) {
        $tmpFile = $tmpFiles[$fileIndex];
        $tmpFilename = basename($tmpFile);
        
        // Generate clean filename
        $cleanFilename = 'gallery_' . $gallery->id . '_' . time() . '.jpg';
        $galleryPath = 'gallery/' . $cleanFilename;
        
        if (Storage::disk('public')->exists($tmpFile)) {
            try {
                // Move file
                Storage::disk('public')->move($tmpFile, $galleryPath);
                
                // Update database
                $gallery->image_path = $galleryPath;
                $gallery->save();
                
                echo "  ✓ Moved: {$tmpFilename}\n";
                echo "  ✓ To: {$galleryPath}\n";
                echo "  ✓ URL: {$gallery->image_url}\n";
                $fixed++;
                $fileIndex++;
            } catch (\Exception $e) {
                echo "  ✗ Error: " . $e->getMessage() . "\n";
            }
        } else {
            echo "  ✗ File not found: {$tmpFile}\n";
        }
    } else {
        echo "  ✗ No more tmp files available\n";
    }
    
    echo "\n";
}

echo "Summary: Fixed {$fixed} gallery records\n";
