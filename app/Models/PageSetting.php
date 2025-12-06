<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'page',
        'section',
        'key',
        'value',
        'type',
        'description',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get settings for a specific page
     */
    public static function getPageSettings(string $page): array
    {
        $settings = self::where('page', $page)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section');

        $result = [];
        foreach ($settings as $section => $sectionSettings) {
            foreach ($sectionSettings as $setting) {
                if ($setting->section) {
                    $result[$setting->section][$setting->key] = self::parseValue($setting->value, $setting->type);
                } else {
                    $result[$setting->key] = self::parseValue($setting->value, $setting->type);
                }
            }
        }

        return $result;
    }

    /**
     * Get a specific setting value
     */
    public static function getSetting(string $page, string $key, ?string $section = null, $default = null)
    {
        $query = self::where('page', $page)
            ->where('key', $key)
            ->where('is_active', true);

        if ($section) {
            $query->where('section', $section);
        }

        $setting = $query->first();

        if (! $setting) {
            return $default;
        }

        return self::parseValue($setting->value, $setting->type);
    }

    /**
     * Set a setting value
     */
    public static function setSetting(string $page, string $key, $value, ?string $section = null, string $type = 'text'): self
    {
        return self::updateOrCreate(
            [
                'page' => $page,
                'key' => $key,
                'section' => $section,
            ],
            [
                'value' => is_array($value) || is_object($value) ? json_encode($value) : $value,
                'type' => $type,
                'is_active' => true,
            ]
        );
    }

    /**
     * Parse value based on type
     */
    protected static function parseValue($value, string $type)
    {
        return match ($type) {
            'json' => json_decode($value, true),
            'boolean' => (bool) $value,
            'integer' => (int) $value,
            'float' => (float) $value,
            'array' => is_string($value) ? json_decode($value, true) : $value,
            default => $value,
        };
    }

    /**
     * Scope for active settings
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific page
     */
    public function scopeForPage($query, string $page)
    {
        return $query->where('page', $page);
    }

    /**
     * Scope for specific section
     */
    public function scopeForSection($query, ?string $section)
    {
        return $query->where('section', $section);
    }
}
