<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    protected $fillable = [
        'album_id',
        'title',
        'description',
        'image_path',
        'category',
        'is_featured',
        'is_active',
        'photo_date',
        'photographer',
        'sort_order',
        'archived_at',
        'archived_by',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'photo_date' => 'date',
        'archived_at' => 'timestamp',
    ];

    // Mutator to clean up image_path before saving
    public function setImagePathAttribute($value): void
    {
        // If it's a full file path (Windows or Unix), extract just the filename
        if ($value && (str_contains($value, '\\') || str_contains($value, '/'))) {
            // Check if it's a temporary file path
            if (str_contains($value, 'Temp') || str_contains($value, 'tmp') || str_contains($value, 'livewire-tmp')) {
                $filename = basename($value);
                // Remove any query parameters or metadata
                $filename = preg_replace('/^[^-]+-meta/', '', $filename);
                $filename = preg_replace('/==-.*$/', '', $filename);
                $filename = preg_replace('/-[^-]+$/', '', $filename);
                
                // If we can't extract a clean filename, generate one
                if (empty($filename) || strlen($filename) < 5) {
                    $filename = uniqid('img_') . '.jpg';
                }
                
                $this->attributes['image_path'] = 'gallery/' . $filename;
                return;
            }
            
            // If it's already a storage path, clean it up
            if (str_contains($value, 'storage/')) {
                $value = str_after($value, 'storage/');
            }
            
            // If it doesn't start with 'gallery/', add it
            if (!str_starts_with($value, 'gallery/')) {
                $filename = basename($value);
                $this->attributes['image_path'] = 'gallery/' . $filename;
                return;
            }
        }
        
        // If it's a URL, extract the path
        if ($value && (str_starts_with($value, 'http://') || str_starts_with($value, 'https://'))) {
            if (str_contains($value, '/storage/')) {
                $value = str_after($value, '/storage/');
            }
        }
        
        // Ensure it starts with 'gallery/' if it's just a filename
        if ($value && !str_contains($value, '/')) {
            $this->attributes['image_path'] = 'gallery/' . $value;
            return;
        }
        
        $this->attributes['image_path'] = $value;
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    // Accessors
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        $path = $this->image_path;

        // If it's a full file path (Windows or Unix temp file), return null
        if (str_contains($path, '\\') || str_contains($path, 'Temp') || str_contains($path, 'tmp')) {
            return null;
        }

        // If the path already starts with http:// or https://, extract just the path
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $parsed = parse_url($path);
            if (isset($parsed['path'])) {
                $path = $parsed['path'];
            } else {
                return null;
            }
        }

        // Remove any leading slashes
        $path = ltrim($path, '/');

        // Remove /storage/ prefix if present (we'll add it back)
        $path = preg_replace('#^storage/#', '', $path);

        // Ensure path starts with 'gallery/' if it doesn't contain a directory
        if (!str_contains($path, '/')) {
            $path = 'gallery/' . $path;
        }

        // Return clean URL: /storage/gallery/filename.jpg
        return '/storage/' . $path;
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::getCategoryLabel($this->category);
    }

    public function getCategoryColorAttribute(): string
    {
        return self::getCategoryColor($this->category);
    }

    public static function getCategoryColor(string $category): string
    {
        return match ($category) {
            'masses_liturgy' => '#F59E0B',
            'events_celebrations' => '#10B981',
            'community_service' => '#3B82F6',
            'church_facilities' => '#6B7280',
            'sacraments' => '#A855F7',
            'youth_ministry' => '#EF4444',
            default => '#6B7280',
        };
    }

    public static function getCategoryLabel(string $category): string
    {
        return match ($category) {
            'masses_liturgy' => 'Masses & Liturgy',
            'events_celebrations' => 'Events & Celebrations',
            'community_service' => 'Community Service',
            'church_facilities' => 'Church Facilities',
            'sacraments' => 'Sacraments',
            'youth_ministry' => 'Youth Ministry',
            default => ucfirst(str_replace('_', ' ', $category)),
        };
    }

    // Query Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopeOrderBySortOrder(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    public function archivedBy(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'archived_by');
    }

    public function archive(\App\Models\User $archivedBy): void
    {
        $this->update([
            'archived_at' => now(),
            'archived_by' => $archivedBy->id,
            'is_active' => false,
        ]);
        
        \App\Models\ActivityLog::record(
            action: 'archived',
            description: 'Archived Gallery Photo: ' . $this->title,
            subject: $this,
            causer: $archivedBy,
            properties: ['archived_by' => $archivedBy->name]
        );
    }

    public function restore(): void
    {
        $this->update([
            'archived_at' => null,
            'archived_by' => null,
            'is_active' => true,
        ]);
        
        $user = auth()->user();
        \App\Models\ActivityLog::record(
            action: 'restored',
            description: 'Restored Gallery Photo: ' . $this->title,
            subject: $this,
            causer: $user,
            properties: []
        );
    }
}
