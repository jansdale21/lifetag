<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\NfcTag>
 */
class NfcTagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tag_uid' => fake()->unique()->regexify('[A-F0-9]{14}'),
            'patient_id' => \App\Models\Patient::factory(),
            'is_active' => true,
            'last_scanned_at' => fake()->optional()->dateTimeBetween('-30 days', 'now'),
            'last_scanned_by' => null,
        ];
    }
}
