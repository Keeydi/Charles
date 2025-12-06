<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Parishioner;
use App\Models\SacramentConfig;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RejectPendingBookingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_bookings_older_than_24_hours_are_rejected(): void
    {
        // Create a parishioner and sacrament config
        $parishioner = Parishioner::factory()->create();
        $sacramentConfig = SacramentConfig::factory()->create(['sacrament_type' => 'binyag']);

        // Create a pending booking that was created more than 24 hours ago
        $oldBooking = Booking::create([
            'parishioner_id' => $parishioner->id,
            'sacrament_config_id' => $sacramentConfig->id,
            'sacrament_type' => 'binyag',
            'requested_date' => now()->addDays(7)->toDateString(),
            'time_slot' => '9:00 AM',
            'number_of_people' => 5,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);
        // Manually set created_at without updating updated_at
        DB::table('bookings')
            ->where('id', $oldBooking->id)
            ->update(['created_at' => now()->subHours(25)]);

        // Create a pending booking that was created less than 24 hours ago
        $newBooking = Booking::create([
            'parishioner_id' => $parishioner->id,
            'sacrament_config_id' => $sacramentConfig->id,
            'sacrament_type' => 'binyag',
            'requested_date' => now()->addDays(8)->toDateString(),
            'time_slot' => '10:30 AM',
            'number_of_people' => 3,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);
        // Manually set created_at without updating updated_at
        DB::table('bookings')
            ->where('id', $newBooking->id)
            ->update(['created_at' => now()->subHours(12)]);

        // Run the command
        $this->artisan('bookings:reject-pending', ['--hours' => '24'])
            ->assertSuccessful();

        // Verify old booking was rejected
        $oldBooking->refresh();
        $this->assertEquals('rejected', $oldBooking->status);
        $this->assertStringContainsString('24 hours', $oldBooking->rejection_reason);

        // Verify new booking is still pending
        $newBooking->refresh();
        $this->assertEquals('pending', $newBooking->status);
    }

    public function test_pending_bookings_with_custom_hours_option(): void
    {
        // Create a parishioner and sacrament config
        $parishioner = Parishioner::factory()->create();
        $sacramentConfig = SacramentConfig::factory()->create(['sacrament_type' => 'wedding']);

        // Create a pending booking that was created more than 1 hour ago
        $oldBooking = Booking::create([
            'parishioner_id' => $parishioner->id,
            'sacrament_config_id' => $sacramentConfig->id,
            'sacrament_type' => 'wedding',
            'requested_date' => now()->addDays(10)->toDateString(),
            'time_slot' => '9:00 AM',
            'number_of_people' => 2,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);
        // Manually set created_at without updating updated_at
        DB::table('bookings')
            ->where('id', $oldBooking->id)
            ->update(['created_at' => now()->subHours(2)]);

        // Run the command with custom hours
        $this->artisan('bookings:reject-pending', ['--hours' => '1'])
            ->assertSuccessful();

        // Verify booking was rejected
        $oldBooking->refresh();
        $this->assertEquals('rejected', $oldBooking->status);
        $this->assertStringContainsString('1 hours', $oldBooking->rejection_reason);
    }

    public function test_non_pending_bookings_are_not_affected(): void
    {
        // Create a parishioner and sacrament config
        $parishioner = Parishioner::factory()->create();
        $sacramentConfig = SacramentConfig::factory()->create(['sacrament_type' => 'confirmation']);

        // Create bookings with different statuses that are older than 24 hours
        $acceptedBooking = Booking::create([
            'parishioner_id' => $parishioner->id,
            'sacrament_config_id' => $sacramentConfig->id,
            'sacrament_type' => 'confirmation',
            'requested_date' => now()->addDays(5)->toDateString(),
            'time_slot' => '10:00 AM',
            'number_of_people' => 1,
            'status' => 'accepted',
            'payment_status' => 'paid',
        ]);
        // Manually set created_at
        DB::table('bookings')
            ->where('id', $acceptedBooking->id)
            ->update(['created_at' => now()->subHours(30)]);

        $rejectedBooking = Booking::create([
            'parishioner_id' => $parishioner->id,
            'sacrament_config_id' => $sacramentConfig->id,
            'sacrament_type' => 'confirmation',
            'requested_date' => now()->addDays(6)->toDateString(),
            'time_slot' => '11:00 AM',
            'number_of_people' => 4,
            'status' => 'rejected',
            'payment_status' => 'unpaid',
        ]);
        // Manually set created_at
        DB::table('bookings')
            ->where('id', $rejectedBooking->id)
            ->update(['created_at' => now()->subHours(30)]);

        // Run the command
        $this->artisan('bookings:reject-pending', ['--hours' => '24'])
            ->assertSuccessful();

        // Verify statuses haven't changed
        $acceptedBooking->refresh();
        $this->assertEquals('accepted', $acceptedBooking->status);

        $rejectedBooking->refresh();
        $this->assertEquals('rejected', $rejectedBooking->status);
    }

    public function test_no_pending_bookings_message(): void
    {
        // Run the command with no pending bookings
        $this->artisan('bookings:reject-pending', ['--hours' => '24'])
            ->assertSuccessful()
            ->expectsOutput('No pending bookings to reject.');
    }
}
