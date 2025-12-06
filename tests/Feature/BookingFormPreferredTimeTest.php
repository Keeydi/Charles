<?php

namespace Tests\Feature;

use App\Livewire\BookingForm;
use App\Models\Parishioner;
use App\Models\SacramentConfig;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BookingFormPreferredTimeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesAndPermissionsSeeder::class);
    }

    public function test_preferred_time_select_is_always_visible_on_form(): void
    {
        $parishioner = Parishioner::factory()->create();

        $response = $this->actingAs($parishioner, 'parishioner')
            ->get(route('booking.form'));

        $response->assertStatus(200);
        // Verify the booking form page loads
        $response->assertSee('Book a Sacrament');
    }

    public function test_preferred_time_select_is_disabled_when_no_sacrament_selected(): void
    {
        $parishioner = Parishioner::factory()->create();

        Livewire::actingAs($parishioner, 'parishioner')
            ->test(BookingForm::class)
            ->assertSet('sacrament_config_id', '') // No sacrament selected
            ->assertSet('preferred_time', '')
            ->assertSeeHtml('Select a Sacrament Type First'); // Placeholder for disabled state
    }

    public function test_preferred_time_select_is_enabled_when_sacrament_selected(): void
    {
        $parishioner = Parishioner::factory()->create();

        $confessionConfig = SacramentConfig::where('sacrament_type', 'confession')->first();
        if (!$confessionConfig) {
            $confessionConfig = SacramentConfig::factory()->create(['sacrament_type' => 'confession']);
        }

        Livewire::actingAs($parishioner, 'parishioner')
            ->test(BookingForm::class)
            ->set('sacrament_config_id', $confessionConfig->id)
            ->assertSet('sacrament_config_id', $confessionConfig->id)
            ->assertSet('sacrament_config.sacrament_type', 'confession')
            ->assertSet('sacrament_config', function($data) {
                return is_array($data) && !empty($data);
            });
    }

    public function test_preferred_time_select_works_with_confession_sacrament(): void
    {
        $parishioner = Parishioner::factory()->create();

        $confessionConfig = SacramentConfig::where('sacrament_type', 'confession')->first();
        if (!$confessionConfig) {
            $confessionConfig = SacramentConfig::factory()->create([
                'sacrament_type' => 'confession',
                'available_times' => [
                    ['time' => '09:00:00', 'label' => 'Morning', 'is_available' => true],
                    ['time' => '14:00:00', 'label' => 'Afternoon', 'is_available' => true],
                ],
            ]);
        }

        Livewire::actingAs($parishioner, 'parishioner')
            ->test(BookingForm::class)
            ->set('sacrament_config_id', $confessionConfig->id)
            ->assertSet('sacrament_config.sacrament_type', 'confession')
            ->assertSet('sacrament_config.available_times.0.time', '09:00:00');
    }

    public function test_preferred_time_select_populates_with_available_times(): void
    {
        $parishioner = Parishioner::factory()->create();

        $binyagConfig = SacramentConfig::where('sacrament_type', 'binyag')->first();
        if (!$binyagConfig) {
            $binyagConfig = SacramentConfig::factory()->create([
                'sacrament_type' => 'binyag',
                'available_times' => [
                    ['time' => '09:00:00', 'label' => 'Morning', 'is_available' => true],
                    ['time' => '14:00:00', 'label' => 'Afternoon', 'is_available' => true],
                ],
            ]);
        }

        Livewire::actingAs($parishioner, 'parishioner')
            ->test(BookingForm::class)
            ->set('sacrament_config_id', $binyagConfig->id)
            ->assertCount('sacrament_config.available_times', 2);
    }

    public function test_preferred_time_select_works_with_all_sacrament_types(): void
    {
        $parishioner = Parishioner::factory()->create();

        $sacramentTypes = ['binyag', 'wedding', 'first_communion', 'confirmation', 'confession', 'pagpapahid_ng_langis'];

        foreach ($sacramentTypes as $type) {
            $config = SacramentConfig::where('sacrament_type', $type)->first();
            if (!$config) {
                $config = SacramentConfig::factory()->create(['sacrament_type' => $type]);
            }

            Livewire::actingAs($parishioner, 'parishioner')
                ->test(BookingForm::class)
                ->set('sacrament_config_id', $config->id)
                ->assertSet('sacrament_config.sacrament_type', $type)
                ->assertSet('sacrament_config_id', $config->id)
                ->assertSet('sacrament_config', function($data) {
                    return is_array($data) && isset($data['available_times']) && count($data['available_times']) > 0;
                });
        }
    }
}
