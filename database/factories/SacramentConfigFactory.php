<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SacramentConfig>
 */
class SacramentConfigFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sacramentType = $this->faker->randomElement([
            'binyag',
            'first_communion',
            'confirmation',
            'confession',
            'wedding',
            'pagpapahid_ng_langis',
        ]);

        return [
            'sacrament_type' => $sacramentType,
            'display_name' => ucfirst(str_replace('_', ' ', $sacramentType)),
            'pricing' => $this->getPricingForType($sacramentType),
            'required_documents' => [],
            'description' => 'A ' . $sacramentType . ' sacrament',
            'booking_policies' => [
                'advance_booking_days' => 7,
                'max_future_booking_months' => 12,
            ],
            'available_times' => $this->getAvailableTimesForType($sacramentType),
            'allowed_days' => [0, 1, 2, 3, 4, 5, 6], // All days
            'is_active' => true,
        ];
    }

    /**
     * Get default pricing for a sacrament type
     */
    private function getPricingForType(string $type): array
    {
        return match ($type) {
            'binyag' => ['saturday' => 500, 'standard' => 0],
            'wedding' => ['both_taga_langkaan' => 3000, 'one_taga_langkaan' => 4000, 'both_not_taga_langkaan' => 5000],
            'first_communion' => ['standard' => 200],
            'confirmation' => ['standard' => 200],
            'confession' => ['standard' => 0],
            'pagpapahid_ng_langis' => ['standard' => 0],
            default => ['standard' => 0],
        };
    }

    /**
     * Get available times for a sacrament type
     */
    private function getAvailableTimesForType(string $type): array
    {
        $baseTime = [
            ['time' => '09:00:00', 'label' => 'Morning', 'is_available' => true],
            ['time' => '14:00:00', 'label' => 'Afternoon', 'is_available' => true],
        ];

        return $baseTime;
    }
}
