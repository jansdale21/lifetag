<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\VitalSign>
 */
class VitalSignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $systolic = fake()->numberBetween(90, 130);
        $diastolic = fake()->numberBetween(60, 85);

        return [
            'measurement_datetime' => fake()->dateTimeBetween('-1 year', 'now'),
            'temperature' => fake()->randomFloat(1, 36.0, 38.5),
            'pulse_rate' => fake()->numberBetween(60, 140),
            'respiratory_rate' => fake()->numberBetween(12, 30),
            'blood_pressure' => "{$systolic}/{$diastolic}",
            'oxygen_saturation' => fake()->numberBetween(95, 100),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
