<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CancellationController extends Controller
{
    /**
     * Request cancellation for a booking (parishioner)
     */
    public function requestCancellation(Request $request, Booking $booking)
    {
        // Check if the authenticated parishioner owns this booking
        if ($booking->parishioner_id !== Auth::guard('parishioner')->id()) {
            return back()->withErrors(['error' => 'Unauthorized']);
        }

        // Validate the cancellation request
        $validated = $request->validate([
            'reason' => 'required|string|min:10|max:500',
        ]);

        // Try to request cancellation
        if ($booking->requestCancellation(Auth::guard('parishioner')->id(), $validated['reason'])) {
            session()->flash('success', 'Cancellation request submitted. The admin will review your request soon.');

            return redirect()->route('my-bookings');
        } else {
            return back()->withErrors(['reason' => 'Unable to request cancellation. Please check if you meet the cancellation requirements.']);
        }
    }

    /**
     * Approve cancellation request (admin)
     */
    public function approveCancellation(Request $request, Booking $booking)
    {
        // This is admin-only, so it should be protected by middleware
        // Check if the booking has a pending cancellation request
        if ($booking->cancellation_status !== 'pending') {
            return back()->withErrors(['error' => 'This booking does not have a pending cancellation request.']);
        }

        $validated = $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        if ($booking->approveCancellation(Auth::id(), $validated['reason'] ?? '')) {
            session()->flash('success', 'Cancellation approved successfully.');

            return back();
        } else {
            return back()->withErrors(['error' => 'Failed to approve cancellation.']);
        }
    }

    /**
     * Reject cancellation request (admin)
     */
    public function rejectCancellation(Request $request, Booking $booking)
    {
        // This is admin-only, so it should be protected by middleware
        // Check if the booking has a pending cancellation request
        if ($booking->cancellation_status !== 'pending') {
            return back()->withErrors(['error' => 'This booking does not have a pending cancellation request.']);
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:5|max:500',
        ]);

        if ($booking->rejectCancellation(Auth::id(), $validated['reason'])) {
            session()->flash('success', 'Cancellation request rejected.');

            return back();
        } else {
            return back()->withErrors(['error' => 'Failed to reject cancellation request.']);
        }
    }
}
