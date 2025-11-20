<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedicalRecord>
 */
class MedicalRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => \App\Models\Patient::factory(),
            'appointment_id' => \App\Models\Appointment::factory(),
            'record_type' => fake()->randomElement(['consultation', 'other']),
            'notes' => fake()->optional()->paragraph(),
            'created_by' => \App\Models\User::factory()->create(['role' => 'admin']),
        ];
    }
}
