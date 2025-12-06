<?php

namespace App\Livewire;

use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class MyBookings extends Component
{
    use WithPagination;

    public $selectedStatus = 'all';

    public $search = '';

    public $selectedBooking = null;

    public $showBookingDetails = false;

    public $showCancellationModal = false;

    public $cancellationReason = '';

    public $bookingToCancel = null;

    protected $queryString = [
        'selectedStatus' => ['except' => 'all'],
        'search' => ['except' => ''],
    ];

    public function mount(): void
    {
        $this->checkCancellationNotifications();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedStatus()
    {
        $this->resetPage();
    }

    /**
     * Check for recent cancellation status updates and show notifications
     */
    private function checkCancellationNotifications(): void
    {
        $recentUpdates = Booking::where('parishioner_id', Auth::guard('parishioner')->id())
            ->where('cancellation_status', '!=', null)
            ->whereNotNull('cancellation_approved_at')
            ->where('cancellation_approved_at', '>=', now()->subMinutes(5))
            ->with('sacramentConfig')
            ->get();

        foreach ($recentUpdates as $booking) {
            $sacramentName = $booking->sacramentConfig->sacrament_display_name ?? 'Sacrament';
            if ($booking->cancellation_status === 'approved') {
                session()->flash('success', "Your cancellation request for {$sacramentName} has been approved.");
            } elseif ($booking->cancellation_status === 'rejected') {
                $reason = $booking->cancellation_approval_reason ? " Reason: {$booking->cancellation_approval_reason}" : '';
                session()->flash('error', "Your cancellation request for {$sacramentName} was rejected.{$reason}");
            }
        }
    }

    public function showDetails($bookingId)
    {
        $this->selectedBooking = Booking::where('id', $bookingId)
            ->where('parishioner_id', Auth::guard('parishioner')->id())
            ->with('sacramentConfig')
            ->first();
        $this->showBookingDetails = true;
    }

    public function closeDetails()
    {
        $this->selectedBooking = null;
        $this->showBookingDetails = false;
    }

    public function downloadDocument($filename)
    {
        if ($this->selectedBooking && in_array($filename, $this->selectedBooking->requirements_uploaded ?? [])) {
            return Storage::disk('private')->download($filename);
        }
    }

    public function downloadReceipt($bookingId)
    {
        $booking = Booking::where('id', $bookingId)
            ->where('parishioner_id', Auth::guard('parishioner')->id())
            ->first();

        if (! $booking) {
            session()->flash('error', 'Booking not found.');

            return;
        }

        // Redirect to the download route
        return redirect()->route('booking.receipt.download', ['bookingId' => $bookingId]);
    }

    /**
     * Open cancellation request modal
     */
    public function openCancellationModal($bookingId)
    {
        $booking = Booking::where('id', $bookingId)
            ->where('parishioner_id', Auth::guard('parishioner')->id())
            ->with('sacramentConfig')
            ->first();

        if ($booking && $booking->canRequestCancellation()) {
            $this->bookingToCancel = $booking;
            $this->cancellationReason = '';
            $this->showCancellationModal = true;
        } else {
            session()->flash('error', 'This booking cannot be cancelled at this time.');
        }
    }

    /**
     * Close cancellation modal
     */
    public function closeCancellationModal()
    {
        $this->showCancellationModal = false;
        $this->bookingToCancel = null;
        $this->cancellationReason = '';
    }

    /**
     * Submit cancellation request
     */
    public function submitCancellationRequest()
    {
        if (! $this->bookingToCancel) {
            session()->flash('error', 'Booking not found.');

            return;
        }

        // Double-check that cancellation is still allowed (policy may have changed)
        if (! $this->bookingToCancel->canRequestCancellation()) {
            session()->flash('error', $this->getCancellationRestrictionMessage($this->bookingToCancel) ?? 'Cancellation is not available for this booking.');
            $this->closeCancellationModal();

            return;
        }

        // Validate reason
        $this->validate([
            'cancellationReason' => 'required|string|min:10|max:500',
        ]);

        // Request cancellation
        if ($this->bookingToCancel->requestCancellation(
            Auth::guard('parishioner')->id(),
            $this->cancellationReason
        )) {
            session()->flash('success', 'Cancellation request submitted! The admin will review it shortly.');
            $this->closeCancellationModal();
        } else {
            session()->flash('error', 'Failed to submit cancellation request.');
        }
    }

    /**
     * Get cancellation status badge
     */
    public function getCancellationStatusBadge($status)
    {
        return match ($status) {
            'pending' => ['bg-yellow-100 text-yellow-800 border-yellow-200', '⏳ Pending Cancellation'],
            'accepted' => ['bg-green-100 text-green-800 border-green-200', '✓ Accepted'],
            'rejected' => ['bg-red-100 text-red-800 border-red-200', '✕ Rejected'],
            default => ['bg-orange-100 text-orange-800 border-orange-200', '✓ Approved'],
        };
    }

    public function render()
    {
        $parishionerId = Auth::guard('parishioner')->id();

        // Get bookings with proper eager loading
        $bookings = Booking::where('parishioner_id', $parishionerId)
            ->with('sacramentConfig')
            ->when($this->selectedStatus !== 'all', fn ($q) => $q->where('status', $this->selectedStatus))
            ->when($this->search, function ($q) {
                $q->where(function ($subQ) {
                    $subQ->whereHas('sacramentConfig', function ($subQuery) {
                        $subQuery->where('sacrament_type', 'like', '%'.$this->search.'%')
                            ->orWhere('display_name', 'like', '%'.$this->search.'%');
                    })
                        ->orWhereJsonContains('sacrament_specific_data->child_name', $this->search)
                        ->orWhereJsonContains('sacrament_specific_data->bride_name', $this->search)
                        ->orWhereJsonContains('sacrament_specific_data->groom_name', $this->search);
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        // Get status counts
        $baseQuery = Booking::where('parishioner_id', $parishionerId);
        $statusCounts = [
            'all' => $baseQuery->count(),
            'pending' => $baseQuery->clone()->where('status', 'pending')->count(),
            'accepted' => $baseQuery->clone()->where('status', 'accepted')->count(),
            'completed' => $baseQuery->clone()->where('status', 'completed')->count(),
            'cancelled' => $baseQuery->clone()->where('status', 'cancelled')->count(),
            'rejected' => $baseQuery->clone()->where('status', 'rejected')->count(),
        ];

        return view('livewire.my-bookings', [
            'bookings' => $bookings,
            'statusCounts' => $statusCounts,
        ])->layout('components.layouts.app', ['title' => 'My Bookings']);
    }

    public function getStatusBadgeClass($status): string
    {
        return match ($status) {
            'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'accepted' => 'bg-blue-100 text-blue-800 border-blue-200',
            'completed' => 'bg-green-100 text-green-800 border-green-200',
            'cancelled' => 'bg-gray-100 text-gray-800 border-gray-200',
            'rejected' => 'bg-red-100 text-red-800 border-red-200',
            'rescheduled' => 'bg-purple-100 text-purple-800 border-purple-200',
            default => 'bg-gray-100 text-gray-800 border-gray-200'
        };
    }

    /**
     * Get cancellation restriction message
     */
    public function getCancellationRestrictionMessage(Booking $booking): ?string
    {
        // Can cancel - no restriction
        if ($booking->canRequestCancellation()) {
            return null;
        }

        // Not paid yet
        if ($booking->status !== 'accepted') {
            return 'Cancellation available only after payment. Please complete payment to enable cancellation.';
        }

        // Booking date has passed
        if ($booking->requested_date->isPast()) {
            return 'Cancellation is not available for past bookings.';
        }

        // Try to get sacrament type from sacramentConfig relationship first, then fallback to sacrament_type field
        $sacramentType = null;
        $sacramentName = 'this sacrament';

        if ($booking->sacramentConfig) {
            $sacramentType = $booking->sacramentConfig->sacrament_type;
            $sacramentName = $booking->sacramentConfig->sacrament_display_name ?? 'this sacrament';
        } elseif ($booking->sacrament_type) {
            $sacramentType = $booking->sacrament_type;
        }

        if (! $sacramentType) {
            return 'Sacrament type could not be determined. Please contact support.';
        }

        // Within advance notice period - determine based on sacrament type
        $minDays = match ($sacramentType) {
            'wedding' => 60, // 2 months
            'binyag' => 30,  // 1 month
            default => 0,    // Other sacraments can cancel anytime
        };

        if ($minDays > 0) {
            // Use absolute value since diffInDays returns negative for future dates
            $daysUntilBooking = abs($booking->requested_date->diffInDays(now()));

            if ($daysUntilBooking < $minDays) {
                $daysUntilEligible = (int) ceil($minDays - $daysUntilBooking);

                return "Cancellation for {$sacramentName} will be available in {$daysUntilEligible} day(s).";
            }
        }

        return 'Cancellation is not available for this booking.';
    }
}
