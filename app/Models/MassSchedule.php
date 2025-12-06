<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MassSchedule extends Model
{
    protected $fillable = [
        'day_of_week',
        'time',
        'type',
        'description',
        'is_active',
    ];

    protected $casts = [
        'time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeByDay(Builder $query, string $day): Builder
    {
        return $query->where('day_of_week', $day);
    }

    public function getFormattedTimeAttribute(): string
    {
        return $this->time->format('g:i A');
    }

    public static function getDaysOfWeek(): array
    {
        return [
            'Monday', 'Tuesday', 'Wednesday', 'Thursday',
            'Friday', 'Saturday', 'Sunday',
        ];
    }

    public static function getTypes(): array
    {
        return [
            'Regular' => 'Regular',
            'Special' => 'Special',
            'First Sunday' => 'First Sunday',
        ];
    }
}
