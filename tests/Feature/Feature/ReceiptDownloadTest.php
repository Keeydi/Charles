<?php

namespace Tests\Feature\Feature;

use App\Models\Booking;
use App\Models\Parishioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceiptDownloadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_parishioner_can_download_their_booking_receipt(): void
    {
        $parishioner = Parishioner::factory()->create();

        $booking = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner->id,
            'sacrament_type' => 'binyag',
        ]);

        $response = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => $booking->id]));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $contentDisposition = $response->headers->get('Content-Disposition');
        $this->assertStringStartsWith('attachment; filename=', $contentDisposition);
    }

    public function test_parishioner_cannot_download_another_parishioner_receipt(): void
    {
        $parishioner1 = Parishioner::factory()->create();
        $parishioner2 = Parishioner::factory()->create();

        $booking = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner1->id,
            'sacrament_type' => 'wedding',
        ]);

        $response = $this->actingAs($parishioner2, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => $booking->id]));

        $response->assertStatus(404);
    }

    public function test_unauthenticated_user_cannot_download_receipt(): void
    {
        $parishioner = Parishioner::factory()->create();

        $booking = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner->id,
            'sacrament_type' => 'confirmation',
        ]);

        $response = $this->get(route('booking.receipt.download', ['bookingId' => $booking->id]));

        // Unauthenticated users should not be able to access protected routes
        $this->assertNotEquals(200, $response->getStatusCode());
    }

    public function test_receipt_download_returns_valid_pdf(): void
    {
        $parishioner = Parishioner::factory()->create();

        $booking = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner->id,
            'sacrament_type' => 'first_communion',
        ]);

        $response = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => $booking->id]));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertNotEmpty($response->headers->get('Content-Disposition'));
    }

    public function test_receipt_filename_includes_booking_id_and_date(): void
    {
        $parishioner = Parishioner::factory()->create();

        $booking = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner->id,
            'sacrament_type' => 'pagpapahid_ng_langis',
        ]);

        $response = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => $booking->id]));

        $response->assertStatus(200);
        $contentDisposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('booking-receipt-'.$booking->id, $contentDisposition);
        $this->assertStringContainsString(date('Y-m-d'), $contentDisposition);
    }

    public function test_nonexistent_booking_returns_404(): void
    {
        $parishioner = Parishioner::factory()->create();

        $response = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => 99999]));

        $response->assertStatus(404);
    }

    public function test_receipt_download_with_parishioner_relationship(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Juan',
            'middle_name' => 'Carlos',
            'last_name' => 'Dela Cruz',
            'email' => 'juan@example.com',
        ]);

        $booking = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner->id,
            'sacrament_type' => 'binyag',
            'amount' => 500,
        ]);

        $response = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => $booking->id]));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_multiple_bookings_can_have_independent_receipts(): void
    {
        $parishioner = Parishioner::factory()->create();

        $booking1 = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner->id,
            'sacrament_type' => 'binyag',
        ]);

        $booking2 = Booking::factory()->accepted()->create([
            'parishioner_id' => $parishioner->id,
            'sacrament_type' => 'wedding',
        ]);

        $response1 = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => $booking1->id]));

        $response2 = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.receipt.download', ['bookingId' => $booking2->id]));

        $response1->assertStatus(200);
        $response2->assertStatus(200);

        // Verify both have PDF headers
        $response1->assertHeader('Content-Type', 'application/pdf');
        $response2->assertHeader('Content-Type', 'application/pdf');

        // Verify filenames are different (based on booking IDs)
        $contentDisposition1 = $response1->headers->get('Content-Disposition');
        $contentDisposition2 = $response2->headers->get('Content-Disposition');

        $this->assertStringContainsString('booking-receipt-' . $booking1->id, $contentDisposition1);
        $this->assertStringContainsString('booking-receipt-' . $booking2->id, $contentDisposition2);
        $this->assertNotEquals($contentDisposition1, $contentDisposition2);
    }
}
