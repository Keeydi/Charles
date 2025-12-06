<?php

namespace App\Models;

use App\Notifications\ParishionerEmailVerificationNotification;
use App\Notifications\ParishionerPasswordResetNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Parishioner extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'phone',
        'password',
        'date_of_birth',
        'gender',
        'address',
        'occupation',
        'is_taga_langkaan',
        'is_active',
        'archived_at',
        'created_by',
        'updated_by',
        'archived_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'timestamp',
        'phone_verified_at' => 'timestamp',
        'date_of_birth' => 'date',
        'is_taga_langkaan' => 'boolean',
        'is_active' => 'boolean',
        'archived_at' => 'timestamp',
        'password' => 'hashed',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function archivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'archived_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeTagaLangkaan(Builder $query): Builder
    {
        return $query->where('is_taga_langkaan', true);
    }

    public function getFullNameAttribute(): string
    {
        $parts = [$this->first_name];

        if ($this->middle_name) {
            $parts[] = $this->middle_name;
        }

        $parts[] = $this->last_name;

        return implode(' ', $parts);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function archive(User $archivedBy): void
    {
        $this->update([
            'archived_at' => now(),
            'archived_by' => $archivedBy->id,
            'is_active' => false,
        ]);
    }

    public function restore(): void
    {
        $this->update([
            'archived_at' => null,
            'archived_by' => null,
            'is_active' => true,
        ]);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ParishionerPasswordResetNotification($token));
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->email;
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new ParishionerEmailVerificationNotification);
    }
}
