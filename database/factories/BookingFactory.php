<?php

namespace Database\Factories;

use App\Models\Parishioner;
use App\Models\SacramentConfig;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Start with a default sacrament type, but this might be overridden
        $sacramentType = 'binyag';

        return [
            'parishioner_id' => Parishioner::factory(),
            'sacrament_type' => $sacramentType,
            'sacrament_config_id' => function (array $attributes) {
                // Look up the config based on the sacrament_type
                $type = $attributes['sacrament_type'] ?? 'binyag';
                $config = SacramentConfig::where('sacrament_type', $type)->first();
                if (! $config) {
                    $config = SacramentConfig::factory()->create(['sacrament_type' => $type]);
                }
                return $config->id;
            },
            'requested_date' => $this->faker->dateTimeBetween('+1 week', '+6 months'),
            'time_slot' => $this->faker->optional()->randomElement(['morning', 'afternoon']),
            'number_of_people' => $this->faker->numberBetween(1, 50),
            'requirements_uploaded' => null,
            'sponsors' => null,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'amount' => $this->faker->numberBetween(500, 5000),
            'payment_date' => null,
            'payment_method' => null,
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'accepted',
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }

    public function rescheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rescheduled',
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_status' => 'paid_on_site',
            'payment_date' => now(),
        ]);
    }

    /**
     * Set a specific sacrament type with its corresponding config
     */
    public function forSacrament(string $sacramentType): static
    {
        return $this->state(function (array $attributes) use ($sacramentType) {
            // Get or create a SacramentConfig for this type
            $sacramentConfig = SacramentConfig::where('sacrament_type', $sacramentType)->first();
            if (! $sacramentConfig) {
                $sacramentConfig = SacramentConfig::factory()->create(['sacrament_type' => $sacramentType]);
            }

            return [
                'sacrament_config_id' => $sacramentConfig->id,
                'sacrament_type' => $sacramentType,
            ];
        });
    }
}
