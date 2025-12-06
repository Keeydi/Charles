<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'subject',
        'message',
        'is_read',
        'admin_reply',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'replied_at' => 'timestamp',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getSubjectLabelAttribute(): string
    {
        return match ($this->subject) {
            'general' => 'General Inquiry',
            'sacraments' => 'Sacraments',
            'ministries' => 'Ministries',
            'events' => 'Events',
            'donations' => 'Donations',
            'support' => 'Pastoral Support',
            'other' => 'Other',
            default => ucfirst($this->subject),
        };
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeReplied($query)
    {
        return $query->whereNotNull('replied_at');
    }
}
