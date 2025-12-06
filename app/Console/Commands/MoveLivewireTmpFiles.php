<?php

namespace App\Console\Commands;

use App\Models\Gallery;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MoveLivewireTmpFiles extends Command
{
    protected $signature = 'gallery:move-tmp-files';
    protected $description = 'Move files from livewire-tmp to gallery folder';

    public function handle()
    {
        $this->info('Moving files from livewire-tmp to gallery...');
        
        // Get all tmp files in the directory
        $allTmpFiles = Storage::disk('public')->files('livewire-tmp');
        $this->info("Found " . count($allTmpFiles) . " files in livewire-tmp");
        
        if (empty($allTmpFiles)) {
            $this->info('No files found in livewire-tmp directory.');
            return;
        }
        
        // Get galleries with broken paths or paths pointing to livewire-tmp
        $brokenGalleries = Gallery::where(function($query) {
            $query->where('image_path', 'like', '%\\%')
                  ->orWhere('image_path', 'like', '%Temp%')
                  ->orWhere('image_path', 'like', '%tmp%')
                  ->orWhere('image_path', 'like', '%C:/%')
                  ->orWhere('image_path', 'like', '%livewire-tmp%');
        })->orderBy('id')->get();
        
        $this->info("Found " . $brokenGalleries->count() . " galleries with broken paths");
        
        // Also find galleries that reference tmp files by filename
        $fixed = 0;
        $fileIndex = 0;
        
        foreach ($brokenGalleries as $gallery) {
            $this->line("Processing Gallery ID: {$gallery->id} - Title: {$gallery->title}");
            $this->line("  Current path: {$gallery->image_path}");
            
            // Try to find matching tmp file
            $matchedFile = null;
            $currentPath = $gallery->image_path;
            
            // Extract filename from current path
            $searchFilename = basename($currentPath);
            
            // Try to find matching file in tmp directory
            foreach ($allTmpFiles as $tmpFile) {
                $tmpBasename = basename($tmpFile);
                
                // Check if filenames match (exact or partial)
                if ($tmpBasename === $searchFilename || 
                    str_contains($tmpBasename, $searchFilename) ||
                    str_contains($searchFilename, $tmpBasename) ||
                    // Check if tmp file contains metadata matching the original filename
                    $this->filesMatch($tmpBasename, $searchFilename)) {
                    $matchedFile = $tmpFile;
                    break;
                }
            }
            
            // If no match found, use next available file
            if (!$matchedFile && $fileIndex < count($allTmpFiles)) {
                $matchedFile = $allTmpFiles[$fileIndex];
                $fileIndex++;
            }
            
            if ($matchedFile && Storage::disk('public')->exists($matchedFile)) {
                $tmpFilename = basename($matchedFile);
                
                // Generate clean filename
                $cleanFilename = $this->generateCleanFilename($gallery, $tmpFilename);
                $galleryPath = 'gallery/' . $cleanFilename;
                
                try {
                    // Move file
                    Storage::disk('public')->move($matchedFile, $galleryPath);
                    
                    // Update database
                    $gallery->image_path = $galleryPath;
                    $gallery->save();
                    
                    $this->info("  ✓ Moved: {$tmpFilename}");
                    $this->info("     To: {$galleryPath}");
                    $this->info("     URL: {$gallery->image_url}");
                    $fixed++;
                } catch (\Exception $e) {
                    $this->error("  ✗ Error: " . $e->getMessage());
                }
            } else {
                $this->warn("  ✗ No matching tmp file found for: {$currentPath}");
            }
            
            $this->newLine();
        }
        
        // Move any remaining tmp files that don't have associated gallery records
        $remainingFiles = array_slice($allTmpFiles, $fileIndex);
        foreach ($remainingFiles as $tmpFile) {
            $tmpFilename = basename($tmpFile);
            $cleanFilename = $this->generateCleanFilename(null, $tmpFilename);
            $galleryPath = 'gallery/' . $cleanFilename;
            
            try {
                Storage::disk('public')->move($tmpFile, $galleryPath);
                $this->info("  ✓ Moved orphaned file: {$tmpFilename} → {$galleryPath}");
            } catch (\Exception $e) {
                $this->error("  ✗ Error moving orphaned file: " . $e->getMessage());
            }
        }
        
        $this->newLine();
        $this->info("Summary: Fixed {$fixed} gallery records");
    }
    
    protected function filesMatch($tmpFilename, $searchFilename): bool
    {
        // Try to decode base64 from Livewire temp filename
        if (preg_match('/-meta(.+?)==-/', $tmpFilename, $matches)) {
            try {
                $decoded = base64_decode($matches[1], true);
                if ($decoded && strlen($decoded) > 0) {
                    $originalName = basename($decoded);
                    return str_contains($originalName, $searchFilename) || 
                           str_contains($searchFilename, $originalName);
                }
            } catch (\Exception $e) {
                // Ignore
            }
        }
        return false;
    }
    
    protected function generateCleanFilename($gallery, $tmpFilename): string
    {
        // Try to decode base64 from Livewire temp filename format: hash-metaBase64==-.ext
        if (preg_match('/-meta(.+?)==-/', $tmpFilename, $matches)) {
            try {
                $decoded = base64_decode($matches[1], true);
                if ($decoded && strlen($decoded) > 0) {
                    $originalName = basename($decoded);
                    $originalName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    if (!empty($originalName) && strlen($originalName) > 5) {
                        // Preserve extension
                        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                        if (!$extension) {
                            $extension = pathinfo($tmpFilename, PATHINFO_EXTENSION) ?: 'jpg';
                        }
                        $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                        return $nameWithoutExt . '.' . $extension;
                    }
                }
            } catch (\Exception $e) {
                // Ignore
            }
        }
        
        // Use gallery title or ID if gallery provided
        if ($gallery && $gallery->title) {
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $gallery->title);
            $filename = strtolower(substr($filename, 0, 50));
            $extension = pathinfo($tmpFilename, PATHINFO_EXTENSION) ?: 'jpg';
            return $filename . '_' . $gallery->id . '.' . $extension;
        }
        
        // Generate a clean filename with proper extension
        $extension = pathinfo($tmpFilename, PATHINFO_EXTENSION) ?: 'jpg';
        if ($gallery) {
            return 'gallery_' . $gallery->id . '_' . time() . '.' . $extension;
        }
        return 'gallery_' . uniqid() . '.' . $extension;
    }
}
