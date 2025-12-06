<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    // Wedding time slot constants
    public const WEDDING_SLOT_MORNING = 'morning';

    public const WEDDING_SLOT_AFTERNOON = 'afternoon';

    // Maximum slots per day
    public const MAX_WEDDING_SLOTS_PER_DAY = 2;

    protected $fillable = [
        'parishioner_id',
        'sacrament_type',
        'sacrament_config_id',
        'requested_date',
        'time_slot',
        'number_of_people',
        'requirements_uploaded',
        'sponsors',
        'status',
        'payment_status',
        'onsite_receipt_number',
        'amount',
        'payment_date',
        'payment_method',
        'payment_reference',
        'notes',
        'rejection_reason',
        'cancellation_reason',
        'cancellation_status',
        'cancellation_request_reason',
        'cancellation_requested_at',
        'cancellation_requested_by',
        'cancellation_approved_at',
        'cancellation_approved_by',
        'cancellation_approval_reason',
        'request_date',
        'processed_at',
        'processed_by',
        'archived_at',
        'created_by',
        'updated_by',
        'archived_by',
        'sacrament_specific_data',
    ];

    protected $casts = [
        'requested_date' => 'date',
        'requirements_uploaded' => 'array',
        'sponsors' => 'array',
        'sacrament_specific_data' => 'array',
        'amount' => 'decimal:2',
        'payment_date' => 'timestamp',
        'request_date' => 'timestamp',
        'processed_at' => 'timestamp',
        'archived_at' => 'timestamp',
        'cancellation_requested_at' => 'timestamp',
        'cancellation_approved_at' => 'timestamp',
    ];

    protected function sponsors(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                if (empty($value)) {
                    return [];
                }

                return is_array($value) ? $value : json_decode($value, true) ?? [];
            },
            set: function ($value) {
                if (is_string($value) && $value === '[]') {
                    return null;
                }
                if (empty($value)) {
                    return null;
                }
                if (is_array($value)) {
                    return empty($value) ? null : json_encode(array_values($value));
                }

                return $value;
            }
        );
    }

    public function parishioner(): BelongsTo
    {
        return $this->belongsTo(Parishioner::class);
    }

    public function sacramentConfig(): BelongsTo
    {
        return $this->belongsTo(SacramentConfig::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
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

    public function cancellationRequestedBy(): BelongsTo
    {
        return $this->belongsTo(Parishioner::class, 'cancellation_requested_by');
    }

    public function cancellationApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancellation_approved_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeAccepted(Builder $query): Builder
    {
        return $query->where('status', 'accepted');
    }

    public function scopeBySacrament(Builder $query, string $sacrament): Builder
    {
        return $query->where('sacrament_type', $sacrament);
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'unpaid');
    }

    public function getSacramentDisplayNameAttribute(): string
    {
        // Use the relationship to access the correct sacrament_type
        return $this->sacramentConfig?->sacrament_display_name ?? 'Unknown Sacrament';
    }

    /**
     * Get the sacrament type through the relationship
     * Use this instead of accessing $this->sacrament_type directly
     */
    public function getSacramentTypeAttribute(): string
    {
        return $this->sacramentConfig?->sacrament_type ?? 'unknown';
    }

    /**
     * Get fee breakdown description for receipts
     */
    public function getFeeBreakdownAttribute(): string
    {
        $data = $this->sacrament_specific_data ?? [];

        // Ensure data is always an array
        if (is_string($data)) {
            $data = json_decode($data, true) ?? [];
        }

        return match ($this->sacrament_type) {
            'binyag' => $this->getBinyagFeeBreakdown($data),
            'wedding' => $this->getWeddingFeeBreakdown($data),
            default => 'Fixed Rate',
        };
    }

    private function getBinyagFeeBreakdown(array $data): string
    {
        $feeType = $data['fee_type'] ?? null;

        return match ($feeType) {
            'saturday' => 'Fixed Fee (Saturday)',
            'sunday' => 'Donation Based (Sunday)',
            default => 'Standard Fee',
        };
    }

    private function getWeddingFeeBreakdown(array $data): string
    {
        $brideTagaLangkaan = $data['bride_taga_langkaan'] ?? false;
        $groomTagaLangkaan = $data['groom_taga_langkaan'] ?? false;

        if ($brideTagaLangkaan && $groomTagaLangkaan) {
            return 'Both Bride & Groom Taga Langkaan';
        } elseif ($brideTagaLangkaan || $groomTagaLangkaan) {
            return 'One from Langkaan';
        }

        return 'Both Not Taga Langkaan';
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'accepted' => 'success',
            'rejected' => 'danger',
            'cancelled' => 'secondary',
            'rescheduled' => 'info',
            default => 'secondary',
        };
    }

    public function canBeCancelled(): bool
    {
        // Can only cancel accepted (paid) bookings
        if ($this->status !== 'accepted') {
            return false;
        }

        // Booking must be in the future
        if (! $this->requested_date->isFuture()) {
            return false;
        }

        // Try to get sacrament type from sacramentConfig relationship first, then fallback to sacrament_type field
        $sacramentType = null;

        if ($this->sacramentConfig) {
            $sacramentType = $this->sacramentConfig->sacrament_type;
        } elseif ($this->sacrament_type) {
            // Fallback to direct field if sacramentConfig not available
            $sacramentType = $this->sacrament_type;
        } else {
            // If we can't determine the sacrament type, don't allow cancellation
            return false;
        }

        // Determine minimum days before cancellation based on sacrament type
        $minDaysBeforeCancel = match ($sacramentType) {
            'wedding' => 60, // 2 months
            'binyag' => 30,  // 1 month
            default => 0,    // Other sacraments can cancel anytime
        };

        // Check if booking is far enough in the future to allow cancellation
        // Calculate days remaining until the booking date
        $daysUntilBooking = (int) $this->requested_date->diffInDays(now());

        // For future dates, diffInDays returns a negative number, so we get the absolute value
        // The booking must have at least minDaysBeforeCancel days remaining
        return abs($daysUntilBooking) >= $minDaysBeforeCancel;
    }

    public function canBeRescheduled(): bool
    {
        return $this->canBeCancelled();
    }

    /**
     * Check if parishioner can request cancellation
     */
    public function canRequestCancellation(): bool
    {
        // Can't request if already cancelled
        if ($this->status === 'cancelled') {
            return false;
        }

        // Can't request if already has a pending cancellation request
        if ($this->cancellation_status === 'pending') {
            return false;
        }

        // Check if cancellation is allowed by policies
        return $this->canBeCancelled();
    }

    /**
     * Request cancellation (by parishioner)
     */
    public function requestCancellation(int $parishionerId, string $reason): bool
    {
        if (! $this->canRequestCancellation()) {
            return false;
        }

        $this->update([
            'cancellation_status' => 'pending',
            'cancellation_request_reason' => $reason,
            'cancellation_requested_at' => now(),
            'cancellation_requested_by' => $parishionerId,
        ]);

        return true;
    }

    /**
     * Approve cancellation (by admin)
     */
    public function approveCancellation(int $adminId, string $reason = ''): bool
    {
        if ($this->cancellation_status !== 'pending') {
            return false;
        }

        $this->update([
            'cancellation_status' => 'approved',
            'status' => 'cancelled',
            'cancellation_approved_at' => now(),
            'cancellation_approved_by' => $adminId,
            'cancellation_approval_reason' => $reason,
            'cancellation_reason' => $this->cancellation_request_reason,
        ]);

        return true;
    }

    /**
     * Reject cancellation (by admin)
     */
    public function rejectCancellation(int $adminId, string $reason = ''): bool
    {
        if ($this->cancellation_status !== 'pending') {
            return false;
        }

        $this->update([
            'cancellation_status' => 'rejected',
            'cancellation_approved_at' => now(),
            'cancellation_approved_by' => $adminId,
            'cancellation_approval_reason' => $reason,
        ]);

        return true;
    }

    /**
     * Check if cancellation request is pending
     */
    public function hasPendingCancellation(): bool
    {
        return $this->cancellation_status === 'pending';
    }

    public function calculateAmount(): ?float
    {
        // Use the relationship instead of querying
        $sacramentConfig = $this->sacramentConfig;
        if (! $sacramentConfig || ! $sacramentConfig->pricing) {
            return null;
        }

        $pricing = $sacramentConfig->pricing;
        $sacramentType = $sacramentConfig->sacrament_type;

        if ($sacramentType === 'wedding') {
            $bothTagaLangkaan = $this->parishioner->is_taga_langkaan &&
                               ($this->sponsors['partner_taga_langkaan'] ?? false);
            $oneTagaLangkaan = $this->parishioner->is_taga_langkaan ||
                              ($this->sponsors['partner_taga_langkaan'] ?? false);

            if ($bothTagaLangkaan) {
                return $pricing['both_taga_langkaan'] ?? 3000;
            } elseif ($oneTagaLangkaan) {
                return $pricing['one_taga_langkaan'] ?? 4000;
            } else {
                return $pricing['both_not_taga_langkaan'] ?? 5000;
            }
        }

        if ($sacramentType === 'binyag') {
            $dayOfWeek = $this->requested_date->dayOfWeek;

            return $dayOfWeek === Carbon::SATURDAY ? ($pricing['saturday'] ?? 500) : null;
        }

        return $pricing['amount'] ?? null;
    }

    public static function getSacramentTypes(): array
    {
        return SacramentConfig::getSacramentTypes();
    }

    public static function getStatuses(): array
    {
        return [
            'pending' => 'Pending',
            'accepted' => 'Accepted',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
            'rescheduled' => 'Rescheduled',
        ];
    }

    public static function getPaymentStatuses(): array
    {
        return [
            'unpaid' => 'Unpaid',
            'paid_on_site' => 'Paid On-Site',
        ];
    }

    public static function getWeddingTimeSlots(): array
    {
        return [
            self::WEDDING_SLOT_MORNING => 'Morning (9:00 AM - 12:00 PM)',
            self::WEDDING_SLOT_AFTERNOON => 'Afternoon (2:00 PM - 5:00 PM)',
        ];
    }

    public static function isWeddingSlotAvailable(Carbon $date, string $slot): bool
    {
        return ! self::query()
            ->active()
            ->where('sacrament_type', 'wedding')
            ->where('requested_date', $date->format('Y-m-d'))
            ->where('time_slot', $slot)
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();
    }

    public static function getAvailableWeddingSlots(Carbon $date): array
    {
        $allSlots = self::getWeddingTimeSlots();
        $availableSlots = [];

        foreach ($allSlots as $key => $label) {
            if (self::isWeddingSlotAvailable($date, $key)) {
                $availableSlots[$key] = $label;
            }
        }

        return $availableSlots;
    }

    public static function isDateFullyBooked(Carbon $date, string $sacramentType): bool
    {
        if ($sacramentType === 'wedding') {
            $bookedSlots = self::query()
                ->active()
                ->where('sacrament_type', 'wedding')
                ->where('requested_date', $date->format('Y-m-d'))
                ->whereIn('status', ['pending', 'accepted'])
                ->count();

            return $bookedSlots >= self::MAX_WEDDING_SLOTS_PER_DAY;
        }

        return false;
    }

    public static function isPastorAvailableForBlessing(Carbon $date): bool
    {
        // Check if there's already a blessing booked for this date
        $existingBooking = self::query()
            ->active()
            ->where('sacrament_type', 'pagpapahid_ng_langis')
            ->where('requested_date', $date->format('Y-m-d'))
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        // Pastor is available if there's no existing booking
        // In a real scenario, you might want to check a separate pastor_availability table
        return ! $existingBooking;
    }

    public static function getSaturdayBaptismFee(): float
    {
        $config = SacramentConfig::where('sacrament_type', 'binyag')->first();
        if ($config && isset($config->pricing['saturday'])) {
            return $config->pricing['saturday'];
        }

        return 500; // Default Saturday baptism fee
    }

    /**
     * Check if a specific date and time slot is available for booking
     * Used for sacraments that don't allow simultaneous bookings
     */
    public static function isTimeSlotAvailable(string $sacramentType, Carbon $date, ?string $timeSlot = null): bool
    {
        // Sacraments that require exclusive time slots (no simultaneous bookings)
        $exclusiveTimeSlotSacraments = [
            'car_blessing', // Car blessing cannot have simultaneous bookings
        ];

        // If this sacrament doesn't require exclusive time slots, it's always available
        if (! in_array($sacramentType, $exclusiveTimeSlotSacraments)) {
            return true;
        }

        // For sacraments requiring exclusive time slots, check if there's a booking at this date/time
        $query = self::query()
            ->active()
            ->where('sacrament_type', $sacramentType)
            ->where('requested_date', $date->format('Y-m-d'))
            ->whereIn('status', ['pending', 'accepted']);

        // If time slot is provided, check for exact match
        if ($timeSlot) {
            $query->where('time_slot', $timeSlot);
        }

        return ! $query->exists();
    }
}
