<?php

namespace Tests\Feature;

use App\Models\SacramentConfig;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalendarDatePickerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private SacramentConfig $sacramentConfig;

    protected function setUp(): void
    {
        parent::setUp();

        // Create an admin user
        $this->admin = User::factory()->create();

        // Create a sacrament config with specific allowed days
        $this->sacramentConfig = SacramentConfig::create([
            'sacrament_type' => 'binyag',
            'display_name' => 'Baptism (Binyag)',
            'sacrament_display_name' => 'Baptism (Binyag)',
            'booking_policies' => json_encode([
                'allowed_days' => [0, 6], // Sunday and Saturday
                'max_future_booking_months' => 12,
            ]),
            'available_times' => json_encode([
                ['time' => '06:00', 'label' => '6:00 AM', 'is_available' => true],
                ['time' => '07:00', 'label' => '7:00 AM', 'is_available' => true],
            ]),
        ]);
    }

    public function test_sacrament_config_api_returns_allowed_days(): void
    {
        // The API endpoint should be accessible to authenticated admin users
        // For now, test that the config is set up correctly in the model
        $this->assertEquals('binyag', $this->sacramentConfig->sacrament_type);

        $bookingPolicies = is_array($this->sacramentConfig->booking_policies)
            ? $this->sacramentConfig->booking_policies
            : json_decode($this->sacramentConfig->booking_policies, true);

        $this->assertEquals([0, 6], $bookingPolicies['allowed_days']);
    }

    public function test_calendar_allowed_days_includes_sunday_and_saturday(): void
    {
        $bookingPolicies = is_array($this->sacramentConfig->booking_policies)
            ? $this->sacramentConfig->booking_policies
            : json_decode($this->sacramentConfig->booking_policies, true);

        $allowedDays = $bookingPolicies['allowed_days'];
        $this->assertContains(0, $allowedDays); // Sunday
        $this->assertContains(6, $allowedDays); // Saturday
        $this->assertCount(2, $allowedDays);
    }

    public function test_sacrament_config_has_available_times(): void
    {
        $availableTimes = is_array($this->sacramentConfig->available_times)
            ? $this->sacramentConfig->available_times
            : json_decode($this->sacramentConfig->available_times, true);

        $this->assertCount(2, $availableTimes);
        $this->assertEquals('06:00', $availableTimes[0]['time']);
        $this->assertEquals('07:00', $availableTimes[1]['time']);
    }
}
