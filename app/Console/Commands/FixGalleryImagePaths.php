<?php

namespace App\Console\Commands;

use App\Models\Gallery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class FixGalleryImagePaths extends Command
{
    protected $signature = 'gallery:fix-paths';
    protected $description = 'Fix broken image paths in gallery records';

    public function handle()
    {
        $this->info('Scanning gallery records and livewire-tmp folder...');
        
        // First, get all files in livewire-tmp
        $tmpFiles = Storage::disk('public')->files('livewire-tmp');
        $this->info("Found " . count($tmpFiles) . " files in livewire-tmp");
        
        $fixed = 0;
        $notFound = 0;
        $moved = 0;
        
        // Get all galleries with broken paths
        $brokenGalleries = Gallery::where(function($query) {
            $query->where('image_path', 'like', '%\\%')
                  ->orWhere('image_path', 'like', '%Temp%')
                  ->orWhere('image_path', 'like', '%tmp%')
                  ->orWhere('image_path', 'like', '%C:/%')
                  ->orWhere('image_path', 'like', '%http://127.0.0.1%');
        })->get();
        
        $this->info("Found " . $brokenGalleries->count() . " galleries with broken paths");
        $this->newLine();
        
        // Process each broken gallery
        foreach ($brokenGalleries as $gallery) {
            $path = $gallery->image_path;
            $this->line("Processing: ID {$gallery->id} - {$path}");
            
            // Try to find matching file in livewire-tmp
            $found = false;
            foreach ($tmpFiles as $tmpFile) {
                $tmpFilename = basename($tmpFile);
                
                // Check if this tmp file might be related to this gallery record
                // We'll match by trying to move any available tmp file to this gallery
                if (!$found) {
                    // Generate a clean filename based on gallery title or ID
                    $cleanFilename = $this->generateCleanFilename($gallery, $tmpFilename);
                    $galleryPath = 'gallery/' . $cleanFilename;
                    
                    // Move the file
                    try {
                        Storage::disk('public')->move($tmpFile, $galleryPath);
                        $gallery->image_path = $galleryPath;
                        $gallery->save();
                        $this->info("  ✓ Moved: {$tmpFilename} → {$galleryPath}");
                        $fixed++;
                        $moved++;
                        $found = true;
                        
                        // Remove from tmpFiles array so it's not used again
                        $tmpFiles = array_diff($tmpFiles, [$tmpFile]);
                        break;
                    } catch (\Exception $e) {
                        $this->warn("  ✗ Error moving file: " . $e->getMessage());
                    }
                }
            }
            
            if (!$found) {
                $this->warn("  ✗ No matching file found in livewire-tmp");
                $notFound++;
            }
        }
        
        // Move any remaining tmp files to gallery (orphaned files)
        foreach ($tmpFiles as $tmpFile) {
            $tmpFilename = basename($tmpFile);
            $cleanFilename = 'gallery_' . uniqid() . '.jpg';
            $galleryPath = 'gallery/' . $cleanFilename;
            
            try {
                Storage::disk('public')->move($tmpFile, $galleryPath);
                $this->info("  ✓ Moved orphaned file: {$tmpFilename} → {$galleryPath}");
                $moved++;
            } catch (\Exception $e) {
                $this->warn("  ✗ Error moving orphaned file: " . $e->getMessage());
            }
        }
        
        $this->newLine();
        $this->info("Summary:");
        $this->line("  Fixed Gallery Records: {$fixed}");
        $this->line("  Files Moved: {$moved}");
        $this->line("  Not Found: {$notFound}");
    }
    
    protected function generateCleanFilename($gallery, $tmpFilename): string
    {
        // Try to extract original filename from Livewire temp format
        // Format: {random}-meta{base64}==-.jpg
        if (preg_match('/-meta(.+?)==-/', $tmpFilename, $matches)) {
            try {
                $decoded = base64_decode($matches[1], true);
                if ($decoded && strlen($decoded) > 0) {
                    $originalName = basename($decoded);
                    // Sanitize filename
                    $originalName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    if (!empty($originalName) && strlen($originalName) > 5) {
                        return $originalName;
                    }
                }
            } catch (\Exception $e) {
                // Ignore decode errors
            }
        }
        
        // Fallback: use gallery title or ID
        if ($gallery->title) {
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $gallery->title);
            $filename = strtolower($filename);
            $filename = substr($filename, 0, 50); // Limit length
            return $filename . '_' . $gallery->id . '.jpg';
        }
        
        // Last resort: use ID and timestamp
        return 'gallery_' . $gallery->id . '_' . time() . '.jpg';
    }
}
