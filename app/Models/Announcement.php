<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'content',
        'excerpt',
        'category',
        'priority',
        'is_active',
        'is_featured',
        'author',
        'announcement_date',
        'expires_at',
        'tags',
        'sort_order',
        'archived_at',
        'archived_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'announcement_date' => 'date',
        'expires_at' => 'date',
        'tags' => 'array',
        'archived_at' => 'timestamp',
    ];

    // Accessors
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'urgent' => 'Urgent',
            'mass_schedule' => 'Mass Schedule',
            'events' => 'Events',
            'general' => 'General',
            'ministry' => 'Ministry',
            'sacraments' => 'Sacraments',
            default => ucfirst($this->category),
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match ($this->category) {
            'urgent' => 'red',
            'mass_schedule' => 'blue',
            'events' => 'green',
            'general' => 'gray',
            'ministry' => 'purple',
            'sacraments' => 'amber',
            default => 'gray',
        };
    }

    public function getPriorityColorAttribute(): string
    {
        return match ($this->priority) {
            'high' => 'red',
            'medium' => 'yellow',
            'low' => 'green',
            default => 'gray',
        };
    }

    public function getExcerptAttribute($value): string
    {
        if ($value) {
            return $value;
        }

        // Auto-generate excerpt from content
        return \Str::limit(strip_tags($this->content), 150);
    }

    public function getFormattedDateAttribute(): string
    {
        $date = $this->announcement_date ?? $this->created_at;

        return $date->format('F j, Y');
    }

    // Query Scopes
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->whereNull('archived_at');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
                ->orWhere('expires_at', '>=', Carbon::today());
        });
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function scopeOrderByPriority(Builder $query): Builder
    {
        return $query->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
            ->orderBy('sort_order')
            ->orderBy('announcement_date', 'desc')
            ->orderBy('created_at', 'desc');
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->orderBy('announcement_date', 'desc')
            ->orderBy('created_at', 'desc');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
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
            description: 'Archived Announcement: ' . $this->title,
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
            description: 'Restored Announcement: ' . $this->title,
            subject: $this,
            causer: $user,
            properties: []
        );
    }
}
