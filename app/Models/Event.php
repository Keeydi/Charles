<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'event_date',
        'event_time',
        'location',
        'image',
        'is_featured',
        'is_active',
        'max_participants',
        'registration_fee',
        'requires_registration',
        'additional_info',
        'archived_at',
        'archived_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_time' => 'datetime:H:i',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'requires_registration' => 'boolean',
        'registration_fee' => 'decimal:2',
        'archived_at' => 'timestamp',
    ];

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::url($this->image) : null;
    }

    public function getFormattedDateAttribute()
    {
        return $this->event_date->format('M j, Y');
    }

    public function getFormattedTimeAttribute()
    {
        return $this->event_time->format('g:i A');
    }

    public function getCategoryLabelAttribute()
    {
        return match ($this->category) {
            'liturgical' => 'Liturgical',
            'community' => 'Community',
            'youth_ministry' => 'Youth Ministry',
            'special_events' => 'Special Events',
            default => ucfirst($this->category),
        };
    }

    public function getCategoryColorAttribute()
    {
        return match ($this->category) {
            'liturgical' => 'amber',
            'community' => 'green',
            'youth_ministry' => 'blue',
            'special_events' => 'purple',
            default => 'gray',
        };
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('archived_at');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', today());
    }

    public function scopePast($query)
    {
        return $query->where('event_date', '<', today());
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    public function archivedBy()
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
            description: 'Archived Event: ' . $this->title,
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
            description: 'Restored Event: ' . $this->title,
            subject: $this,
            causer: $user,
            properties: []
        );
    }
}
