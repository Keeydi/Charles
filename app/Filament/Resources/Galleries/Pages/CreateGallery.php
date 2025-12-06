<?php

namespace App\Filament\Resources\Galleries\Pages;

use App\Filament\Resources\Galleries\GalleryResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateGallery extends CreateRecord
{
    protected static string $resource = GalleryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Process the image_path to ensure it's moved from livewire-tmp to gallery
        if (isset($data['image_path']) && !empty($data['image_path'])) {
            $data['image_path'] = $this->processImagePath($data['image_path']);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // After creating, ensure the file is in the right place
        if ($this->record->image_path) {
            $this->ensureFileInGallery($this->record);
        }
    }

    protected function processImagePath($path): string
    {
        if (!$path) {
            return $path;
        }

        $disk = Storage::disk('public');

        // Remove any leading slashes or storage prefixes
        $path = ltrim($path, '/');
        $path = str_replace('storage/', '', $path);

        // If it's already in gallery/, verify it exists and return
        if (str_starts_with($path, 'gallery/')) {
            if ($disk->exists($path)) {
                return $path;
            }
            // If file doesn't exist, try to find it in livewire-tmp
            $filename = basename($path);
            $tmpPath = 'livewire-tmp/' . $filename;
            if ($disk->exists($tmpPath)) {
                $disk->move($tmpPath, $path);
                return $path;
            }
        }

        // If it's in livewire-tmp, move it to gallery
        if (str_starts_with($path, 'livewire-tmp/')) {
            $filename = $this->generateCleanFilename(basename($path));
            $galleryPath = 'gallery/' . $filename;
            
            if ($disk->exists($path)) {
                $disk->move($path, $galleryPath);
                return $galleryPath;
            }
        }

        // Check if file exists in livewire-tmp with just the filename
        $filename = basename($path);
        $tmpPath = 'livewire-tmp/' . $filename;
        if ($disk->exists($tmpPath)) {
            $cleanFilename = $this->generateCleanFilename($filename);
            $galleryPath = 'gallery/' . $cleanFilename;
            $disk->move($tmpPath, $galleryPath);
            return $galleryPath;
        }

        // If it's just a filename without directory, check livewire-tmp first
        if (!str_contains($path, '/')) {
            $tmpPath = 'livewire-tmp/' . $path;
            if ($disk->exists($tmpPath)) {
                $cleanFilename = $this->generateCleanFilename($path);
                $galleryPath = 'gallery/' . $cleanFilename;
                $disk->move($tmpPath, $galleryPath);
                return $galleryPath;
            }
            // If not in tmp, assume it should be in gallery
            return 'gallery/' . $path;
        }

        // If it's a full URL, extract the path
        if (str_contains($path, '/storage/')) {
            $path = str_after($path, '/storage/');
            return $this->processImagePath($path); // Recursively process
        }

        // If it's a Windows/Unix temp path, try to find matching file in livewire-tmp
        if (str_contains($path, '\\') || str_contains($path, 'Temp') || str_contains($path, 'tmp')) {
            $tmpFiles = $disk->files('livewire-tmp');
            $searchFilename = basename($path);
            
            foreach ($tmpFiles as $tmpFile) {
                $tmpBasename = basename($tmpFile);
                // Try to match by filename or by checking if the tmp file contains metadata matching the original
                if ($tmpBasename === $searchFilename || 
                    str_contains($tmpBasename, $searchFilename) ||
                    str_contains($searchFilename, $tmpBasename)) {
                    
                    $cleanFilename = $this->generateCleanFilename($tmpBasename);
                    $galleryPath = 'gallery/' . $cleanFilename;
                    
                    if ($disk->exists($tmpFile)) {
                        $disk->move($tmpFile, $galleryPath);
                        return $galleryPath;
                    }
                }
            }
            
            // If no match found, generate a new filename
            $extension = pathinfo($searchFilename, PATHINFO_EXTENSION) ?: 'jpg';
            return 'gallery/' . uniqid('img_') . '.' . $extension;
        }

        // Default: ensure it's in gallery directory
        if (!str_starts_with($path, 'gallery/')) {
            return 'gallery/' . basename($path);
        }

        return $path;
    }

    protected function ensureFileInGallery($record): void
    {
        if (!$record->image_path) {
            return;
        }

        $path = $record->image_path;

        // If path is broken, try to fix it
        if (str_contains($path, '\\') || str_contains($path, 'Temp') || str_contains($path, 'tmp')) {
            $tmpFiles = Storage::disk('public')->files('livewire-tmp');
            if (!empty($tmpFiles)) {
                $tmpFile = $tmpFiles[0];
                $filename = $this->generateCleanFilename(basename($tmpFile), $record);
                $galleryPath = 'gallery/' . $filename;
                
                if (Storage::disk('public')->exists($tmpFile)) {
                    Storage::disk('public')->move($tmpFile, $galleryPath);
                    $record->image_path = $galleryPath;
                    $record->save();
                }
            }
        }
    }

    protected function generateCleanFilename($tmpFilename, $record = null): string
    {
        // Try to decode base64 from Livewire temp filename format: hash-metaBase64==-.ext
        if (preg_match('/-meta(.+?)==-/', $tmpFilename, $matches)) {
            try {
                $decoded = base64_decode($matches[1], true);
                if ($decoded && strlen($decoded) > 0) {
                    $originalName = basename($decoded);
                    $originalName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                    if (!empty($originalName) && strlen($originalName) > 5) {
                        // Preserve extension if present
                        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                        if (!$extension) {
                            $extension = pathinfo($tmpFilename, PATHINFO_EXTENSION) ?: 'jpg';
                        }
                        $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
                        return $nameWithoutExt . '.' . $extension;
                    }
                }
            } catch (\Exception $e) {
                // Ignore and continue
            }
        }

        // Use record title if available
        if ($record && $record->title) {
            $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $record->title);
            $filename = strtolower(substr($filename, 0, 50));
            $extension = pathinfo($tmpFilename, PATHINFO_EXTENSION) ?: 'jpg';
            return $filename . '_' . ($record->id ?? uniqid()) . '.' . $extension;
        }

        // Generate a clean filename with proper extension
        $extension = pathinfo($tmpFilename, PATHINFO_EXTENSION) ?: 'jpg';
        return uniqid('gallery_') . '.' . $extension;
    }
}
