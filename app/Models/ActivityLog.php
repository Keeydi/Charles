<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Request;

class ActivityLog extends Model
{
    protected $fillable = [
        'causer_type',
        'causer_id',
        'subject_type',
        'subject_id',
        'action',
        'description',
        'url',
        'method',
        'ip_address',
        'user_agent',
        'properties',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    /**
     * Get the causer (user who performed the action).
     */
    public function causer(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the subject (what was acted upon).
     */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Record a new activity log entry.
     */
    public static function record(
        string $action,
        ?string $description = null,
        ?Model $subject = null,
        ?Model $causer = null,
        array $properties = []
    ): void {
        $request = Request::instance();
        
        static::create([
            'causer_type' => $causer ? get_class($causer) : null,
            'causer_id' => $causer?->getKey(),
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject?->getKey(),
            'action' => $action,
            'description' => $description ?? $action,
            'url' => $request ? $request->fullUrl() : null,
            'method' => $request ? $request->method() : null,
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
            'properties' => $properties,
        ]);
    }

    /**
     * Get the causer name.
     */
    public function getCauserNameAttribute(): string
    {
        if (!$this->causer_type || !$this->causer_id) {
            return 'System';
        }

        // Try to load the causer if not already loaded
        if (!$this->relationLoaded('causer')) {
            try {
                $this->load('causer');
            } catch (\Exception $e) {
                // If causer is deleted or doesn't exist, return fallback
                return class_basename($this->causer_type) . ' #' . $this->causer_id . ' (Deleted)';
            }
        }

        if (!$this->causer) {
            return class_basename($this->causer_type) . ' #' . $this->causer_id . ' (Deleted)';
        }

        // Handle User model (has 'name' attribute)
        if ($this->causer instanceof \App\Models\User) {
            return $this->causer->name ?? $this->causer->email ?? 'User #' . $this->causer_id;
        }

        // Handle Parishioner model (has 'first_name' and 'last_name' attributes)
        if ($this->causer instanceof \App\Models\Parishioner) {
            $name = trim(($this->causer->first_name ?? '') . ' ' . ($this->causer->last_name ?? ''));
            if (!empty($name)) {
                return $name;
            }
            return $this->causer->email ?? 'Parishioner #' . $this->causer_id;
        }

        // Fallback for other models
        if (isset($this->causer->name)) {
            return $this->causer->name;
        }

        if (isset($this->causer->first_name) && isset($this->causer->last_name)) {
            return trim($this->causer->first_name . ' ' . $this->causer->last_name);
        }

        if (isset($this->causer->email)) {
            return $this->causer->email;
        }

        return class_basename($this->causer_type) . ' #' . $this->causer_id;
    }

    /**
     * Get the subject name.
     */
    public function getSubjectNameAttribute(): string
    {
        if (!$this->subject) {
            return '-';
        }

        if (method_exists($this->subject, 'title')) {
            return $this->subject->title;
        }

        if (method_exists($this->subject, 'name')) {
            return $this->subject->name;
        }

        return class_basename($this->subject_type) . ' #' . $this->subject_id;
    }
}




