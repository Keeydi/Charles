<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Outerweb\Settings\Models\Setting;

class SettingsHelper
{
    protected static int $cacheTime = 3600; // 1 hour

    /**
     * Get a setting value with caching
     */
    public static function get(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }

    /**
     * Set a setting value and clear cache
     */
    public static function set(string $key, $value): void
    {
        Setting::set($key, $value);
    }

    /**
     * Get church information
     */
    public static function getChurchInfo(): array
    {
        return [
            'name' => static::get('church.name', 'Saint Paul Parish Church'),
            'address' => static::get('church.address', ''),
            'phone' => static::get('church.phone', null) ?: '+63 46 416 2345',
            'email' => static::get('church.email', null) ?: 'contact@saintpaulparish.ph',
            'priest' => static::get('church.priest', ''),
            'logo' => static::get('church.logo', null),
            'mission' => static::get('church.mission', ''),
            'carousel_images' => static::get('church.carousel_images', []),
        ];
    }

    /**
     * Get email settings
     */
    public static function getEmailSettings(): array
    {
        return [
            'from_address' => static::get('email.mail_from_address', config('mail.from.address')),
            'from_name' => static::get('email.mail_from_name', config('mail.from.name')),
            'send_confirmations' => static::get('email.send_booking_confirmations', true),
            'send_reminders' => static::get('email.send_booking_reminders', true),
            'reminder_days' => static::get('email.reminder_days_before', 3),
        ];
    }

    /**
     * Get sacrament settings
     */
    public static function getSacramentSettings(): array
    {
        return [
            'advance_days' => static::get('sacraments.booking_advance_days', 7),
            'max_months' => static::get('sacraments.max_booking_months', 12),
            'require_payment' => static::get('sacraments.require_payment', true),
            'auto_approve' => static::get('sacraments.auto_approve_bookings', false),
            'default_fee' => static::get('sacraments.default_booking_fee', 500),
        ];
    }

    /**
     * Get appearance settings
     */
    public static function getAppearanceSettings(): array
    {
        return [
            'theme_color' => static::get('appearance.theme_color', 'amber'),
            'dark_mode' => static::get('appearance.dark_mode_enabled', false),
            'favicon' => static::get('appearance.favicon', null),
            'custom_css' => static::get('appearance.custom_css', ''),
        ];
    }

    /**
     * Check if maintenance mode is enabled
     */
    public static function isMaintenanceMode(): bool
    {
        return (bool) static::get('general.maintenance_mode', false);
    }

    /**
     * Clear all settings cache
     */
    public static function clearCache(): void
    {
        Cache::forget(config('settings.cache_key'));
    }
}
