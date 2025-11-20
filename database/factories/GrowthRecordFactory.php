<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GrowthRecord>
 */
class GrowthRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $weight = fake()->randomFloat(2, 3, 80);
        $height = fake()->randomFloat(2, 50, 180);
        $heightInMeters = $height / 100;
        $bmi = $weight / ($heightInMeters * $heightInMeters);

        return [
            'measurement_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'weight' => $weight,
            'height' => $height,
            'head_circumference' => fake()->randomFloat(2, 30, 55),
            'bmi' => round($bmi, 2),
            'weight_for_age_percentile' => fake()->randomFloat(2, 3, 97),
            'height_for_age_percentile' => fake()->randomFloat(2, 3, 97),
            'weight_for_height_percentile' => fake()->randomFloat(2, 3, 97),
            'bmi_for_age_percentile' => fake()->randomFloat(2, 3, 97),
            'head_circumference_percentile' => fake()->randomFloat(2, 3, 97),
            'developmental_milestones' => fake()->optional()->sentence(),
            'nutrition_notes' => fake()->optional()->sentence(),
            'behavior_sleep_notes' => fake()->optional()->sentence(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
