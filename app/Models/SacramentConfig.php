<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SacramentConfig extends Model
{
    use HasFactory;

    protected $fillable = [
        'sacrament_type',
        'display_name',
        'pricing',
        'required_documents',
        'description',
        'booking_policies',
        'available_times',
        'allowed_days',
        'is_active',
    ];

    protected $casts = [
        'pricing' => 'array',
        'available_times' => 'array',
        'allowed_days' => 'array',
        'booking_policies' => 'array',
        'required_documents' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeBySacrament(Builder $query, string $sacrament): Builder
    {
        return $query->where('sacrament_type', $sacrament);
    }

    public function getSacramentDisplayNameAttribute(): string
    {
        // Return the display_name from database, fallback to formatted sacrament_type
        return $this->display_name ?? ucfirst(str_replace('_', ' ', $this->sacrament_type));
    }

    public function getMinDaysBeforeCancelAttribute(): int
    {
        return $this->booking_policies['min_days_before_cancel'] ?? 0;
    }

    public function getMinDaysBeforeRescheduleAttribute(): int
    {
        return $this->booking_policies['min_days_before_reschedule'] ?? 0;
    }

    public static function getSacramentTypes(): array
    {
        return self::active()
            ->get()
            ->mapWithKeys(fn ($config) => [$config->sacrament_type => $config->sacrament_display_name])
            ->toArray();
    }
}
