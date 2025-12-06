<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RejectPendingBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:reject-pending {--hours=24 : Number of hours to wait before rejecting pending bookings}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Automatically reject pending sacrament bookings that have not been processed within the specified time period';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hours = (int) $this->option('hours');
        $cutoffTime = Carbon::now()->subHours($hours);

        try {
            $rejectedCount = 0;

            // Find all pending bookings created more than the specified hours ago
            $pendingBookings = Booking::where('status', 'pending')
                ->where('created_at', '<', $cutoffTime)
                ->get();

            if ($pendingBookings->isEmpty()) {
                $this->info('No pending bookings to reject.');

                return self::SUCCESS;
            }

            $this->info("Found {$pendingBookings->count()} pending bookings to reject.");

            foreach ($pendingBookings as $booking) {
                try {
                    $oldStatus = $booking->status;

                    $booking->update([
                        'status' => 'rejected',
                        'rejection_reason' => 'Automatically rejected due to no response within '.$hours.' hours of submission.',
                    ]);

                    // Audit log: booking automatically rejected
                    ActivityLog::record(
                        action: 'booking.auto_rejected',
                        description: 'Booking automatically rejected due to no response within ' . $hours . ' hours',
                        subject: $booking,
                        causer: null, // system action
                        properties: [
                            'from_status' => $oldStatus,
                            'to_status' => 'rejected',
                            'reason' => 'no_response_within_'.$hours.'_hours',
                        ]
                    );

                    $this->line("✓ Rejected booking #{$booking->id} (Parishioner ID: {$booking->parishioner_id}, Sacrament: {$booking->sacrament_type})");
                    $rejectedCount++;
                } catch (\Exception $e) {
                    $this->error("✗ Failed to reject booking #{$booking->id}: {$e->getMessage()}");
                }
            }

            $this->info("\nSuccessfully rejected {$rejectedCount} pending bookings.");

            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Error rejecting pending bookings: {$e->getMessage()}");

            return self::FAILURE;
        }
    }
}
