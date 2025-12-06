<?php

namespace App\Filament\Resources\Galleries\Pages;

use App\Filament\Resources\Galleries\GalleryResource;
use App\Models\Album;
use App\Models\Gallery;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class BatchUploadGalleries extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = GalleryResource::class;

    protected string $view = 'filament.resources.galleries.pages.batch-upload-galleries';

    protected static ?string $title = 'Batch Upload Photos';

    public ?int $album_id = null;
    public ?string $title_prefix = null;
    public ?string $description = null;
    public ?string $category = null;
    public ?string $photo_date = null;
    public array $photos = [];

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('album_id')
                    ->label('Album')
                    ->options(fn () => Album::query()->orderBy('name')->pluck('name', 'id'))
                    ->required()
                    ->native(false)
                    ->preload(),

                TextInput::make('title_prefix')
                    ->label('Title Prefix')
                    ->placeholder('Optional title prefix (e.g. Event Name)')
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Description (optional, applied to all)')
                    ->rows(3)
                    ->columnSpanFull(),

                Select::make('category')
                    ->required()
                    ->native(false)
                    ->options([
                        'masses_liturgy' => 'Masses & Liturgy',
                        'events_celebrations' => 'Events & Celebrations',
                        'community_service' => 'Community Service',
                        'church_facilities' => 'Church Facilities',
                        'sacraments' => 'Sacraments',
                        'youth_ministry' => 'Youth Ministry',
                    ]),

                DatePicker::make('photo_date')
                    ->label('Photo Date')
                    ->native(false)
                    ->default(now()),

                FileUpload::make('photos')
                    ->label('Photos')
                    ->required()
                    ->multiple()
                    ->image()
                    ->disk('public')
                    ->directory('gallery')
                    ->visibility('public')
                    ->imageEditor()
                    ->columnSpanFull(),
            ]);
    }

    public function submit(): void
    {
        $photos = $this->photos ?? [];
        if (empty($photos)) {
            Notification::make()
                ->title('No photos selected')
                ->danger()
                ->send();

            return;
        }

        $count = 0;
        $disk = Storage::disk('public');
        $errors = [];
        
        // Log all received paths for debugging
        \Log::info('Batch upload - received photos', [
            'count' => count($photos),
            'paths' => $photos,
        ]);
        
        // Get all files currently in livewire-tmp before processing
        $allTmpFiles = $disk->files('livewire-tmp');
        \Log::info('Batch upload - files in livewire-tmp', [
            'count' => count($allTmpFiles),
            'files' => $allTmpFiles,
        ]);
        
        foreach ($photos as $originalPath) {
            $count++;
            
            // Normalize the path - remove any leading slashes or storage prefixes
            $path = ltrim($originalPath, '/');
            $path = str_replace('storage/', '', $path);
            
            \Log::info("Batch upload - processing photo {$count}", [
                'original_path' => $originalPath,
                'normalized_path' => $path,
            ]);
            
            // Check various possible locations for the file
            $tmpPath = null;
            $galleryPath = null;
            
            // Check if path explicitly contains livewire-tmp
            if (str_contains($path, 'livewire-tmp')) {
                $tmpPath = $path;
            } elseif (str_starts_with($path, 'livewire-tmp/')) {
                $tmpPath = $path;
            } elseif ($disk->exists('livewire-tmp/' . $path)) {
                $tmpPath = 'livewire-tmp/' . $path;
            } elseif ($disk->exists('livewire-tmp/' . basename($path))) {
                $tmpPath = 'livewire-tmp/' . basename($path);
            } elseif (!str_starts_with($path, 'gallery/') && $disk->exists($path)) {
                // File might already be moved but path doesn't reflect it
                if (str_contains($path, 'livewire-tmp')) {
                    $tmpPath = $path;
                }
            }
            
            // If we found a tmp file, move it
            if ($tmpPath && $disk->exists($tmpPath)) {
                $filename = basename($tmpPath);
                $cleanFilename = $this->extractCleanFilename($filename, $count);
                $galleryPath = 'gallery/' . $cleanFilename;
                
                try {
                    \Log::info("Batch upload - moving file", [
                        'from' => $tmpPath,
                        'to' => $galleryPath,
                    ]);
                    
                    // Move file from livewire-tmp to gallery
                    $disk->move($tmpPath, $galleryPath);
                    $path = $galleryPath;
                    
                    \Log::info("Batch upload - file moved successfully", [
                        'final_path' => $path,
                    ]);
                } catch (\Exception $e) {
                    $errors[] = "Error moving file {$filename}: " . $e->getMessage();
                    \Log::error('Batch upload file move error', [
                        'tmp_path' => $tmpPath,
                        'gallery_path' => $galleryPath,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                    continue;
                }
            } elseif ($tmpPath && !$disk->exists($tmpPath)) {
                // Try to find file by matching filename in all tmp files
                $filename = basename($tmpPath);
                $found = false;
                
                foreach ($allTmpFiles as $tmpFile) {
                    $tmpBasename = basename($tmpFile);
                    if ($tmpBasename === $filename || 
                        str_contains($tmpBasename, $filename) ||
                        str_contains($filename, $tmpBasename)) {
                        
                        $cleanFilename = $this->extractCleanFilename($tmpBasename, $count);
                        $galleryPath = 'gallery/' . $cleanFilename;
                        
                        try {
                            $disk->move($tmpFile, $galleryPath);
                            $path = $galleryPath;
                            $found = true;
                            \Log::info("Batch upload - found and moved file", [
                                'found_at' => $tmpFile,
                                'moved_to' => $galleryPath,
                            ]);
                            break;
                        } catch (\Exception $e) {
                            $errors[] = "Error moving file {$tmpFile}: " . $e->getMessage();
                            continue;
                        }
                    }
                }
                
                if (!$found) {
                    $errors[] = "File not found: {$tmpPath}";
                    \Log::warning('Batch upload file not found', [
                        'tmp_path' => $tmpPath,
                        'all_tmp_files' => $allTmpFiles,
                    ]);
                    continue;
                }
            } else {
                // File is already in the correct location or needs gallery/ prefix
                if (!str_starts_with($path, 'gallery/')) {
                    $filename = basename($path);
                    $path = 'gallery/' . $filename;
                }
                
                // Verify file exists
                if (!$disk->exists($path)) {
                    $errors[] = "File does not exist: {$path}";
                    \Log::warning('Batch upload - file path does not exist', [
                        'path' => $path,
                    ]);
                    continue;
                }
            }
            
            // Create gallery record
            try {
                Gallery::create([
                    'album_id' => $this->album_id,
                    'title' => ($this->title_prefix ?? 'Photo').' #'.$count,
                    'description' => $this->description ?? null,
                    'image_path' => $path,
                    'category' => $this->category,
                    'photo_date' => $this->photo_date,
                    'is_active' => true,
                ]);
                
                \Log::info("Batch upload - gallery record created", [
                    'gallery_id' => Gallery::latest()->first()->id,
                    'image_path' => $path,
                ]);
            } catch (\Exception $e) {
                $errors[] = "Error creating gallery record: " . $e->getMessage();
                \Log::error('Batch upload - gallery creation error', [
                    'error' => $e->getMessage(),
                    'data' => [
                        'album_id' => $this->album_id,
                        'image_path' => $path,
                    ],
                ]);
            }
        }

        if (!empty($errors)) {
            Notification::make()
                ->title("Uploaded {$count} photos with " . count($errors) . " errors")
                ->body(implode("\n", array_slice($errors, 0, 3)))
                ->warning()
                ->send();
        } else {
            Notification::make()
                ->title("Uploaded {$count} photos successfully")
                ->success()
                ->send();
        }

        $this->redirect(GalleryResource::getUrl('index'));
    }
    
    protected function extractCleanFilename($tmpFilename, $index): string
    {
        // Try to decode base64 from Livewire temp filename format: hash-metaBase64==-.ext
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
                // Fall through to generate name
            }
        }
        
        // Generate a clean filename
        $extension = pathinfo($tmpFilename, PATHINFO_EXTENSION) ?: 'jpg';
        return 'gallery_' . uniqid() . '_' . $index . '.' . $extension;
    }
}


