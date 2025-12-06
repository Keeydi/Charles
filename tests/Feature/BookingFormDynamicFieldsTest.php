<?php

namespace Tests\Feature;

use App\Models\Parishioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingFormDynamicFieldsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_booking_form_displays_dynamic_fields_for_binyag()
    {
        // Create and authenticate a parishioner
        $parishioner = Parishioner::factory()->create();
        $this->actingAs($parishioner, 'parishioner');

        // Visit the booking form
        $response = $this->get(route('booking.form'));

        // Assert the page loads successfully
        $response->assertStatus(200);

        // Assert the form contains key elements
        $response->assertSee('Book a Sacrament');
        $response->assertSee('Sacrament Type');
        $response->assertSee('sacramentConfigs');
        $response->assertSee('fieldDefinitions');

        // Assert field definitions are embedded in the JavaScript
        $response->assertSee('child_name');
        $response->assertSee('birth_date');
        $response->assertSee('godparents');
        $response->assertSee('Baptism Information');
    }

    public function test_booking_form_displays_dynamic_fields_for_wedding()
    {
        // Create and authenticate a parishioner
        $parishioner = Parishioner::factory()->create();
        $this->actingAs($parishioner, 'parishioner');

        // Visit the booking form
        $response = $this->get(route('booking.form'));

        // Assert the page loads successfully
        $response->assertStatus(200);

        // Assert it contains wedding option
        $response->assertSee('Wedding');

        // Assert wedding-specific field definitions are present
        $response->assertSee('bride_name');
        $response->assertSee('groom_name');
        $response->assertSee('sponsors');
    }

    public function test_booking_form_shows_requirements_from_config()
    {
        // Create and authenticate a parishioner
        $parishioner = Parishioner::factory()->create();
        $this->actingAs($parishioner, 'parishioner');

        // Visit the booking form
        $response = $this->get(route('booking.form'));

        // Assert the page loads successfully
        $response->assertStatus(200);

        // Assert requirements display is present
        $response->assertSee('Required Documents');
        $response->assertSee('displayRequirements');
    }

    public function test_booking_form_embedded_sacrament_configs()
    {
        // Create and authenticate a parishioner
        $parishioner = Parishioner::factory()->create();
        $this->actingAs($parishioner, 'parishioner');

        // Visit the booking form
        $response = $this->get(route('booking.form'));

        // Assert the page loads successfully
        $response->assertStatus(200);

        // Assert sacrament configs are embedded as JSON
        $response->assertSee('sacramentConfigs');
        $response->assertSee('allowed_days');
        $response->assertSee('available_times');
    }
}
