<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vaccination>
 */
class VaccinationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vaccines = [
            ['name' => 'MMR (Measles, Mumps, Rubella)', 'doses' => 2, 'manufacturer' => 'Merck'],
            ['name' => 'Hepatitis B', 'doses' => 3, 'manufacturer' => 'GSK'],
            ['name' => 'DTaP (Diphtheria, Tetanus, Pertussis)', 'doses' => 5, 'manufacturer' => 'Sanofi'],
            ['name' => 'Polio (IPV)', 'doses' => 4, 'manufacturer' => 'Sanofi'],
            ['name' => 'COVID-19', 'doses' => 2, 'manufacturer' => fake()->randomElement(['Pfizer', 'Moderna', 'Sinovac'])],
            ['name' => 'Influenza (Flu)', 'doses' => 1, 'manufacturer' => fake()->randomElement(['Sanofi', 'GSK', 'Seqirus'])],
            ['name' => 'Varicella (Chickenpox)', 'doses' => 2, 'manufacturer' => 'Merck'],
            ['name' => 'Pneumococcal (PCV)', 'doses' => 4, 'manufacturer' => 'Pfizer'],
        ];

        $vaccine = fake()->randomElement($vaccines);
        $doseNumber = fake()->numberBetween(1, $vaccine['doses']);
        $administeredDate = fake()->dateTimeBetween('-2 years', 'now');

        return [
            'patient_id' => \App\Models\Patient::factory(),
            'appointment_id' => null, // Can be set manually or via relationship
            'vaccine_name' => $vaccine['name'],
            'vaccine_manufacturer' => $vaccine['manufacturer'],
            'batch_number' => strtoupper(fake()->bothify('??-#####')),
            'dose_number' => $doseNumber,
            'total_doses_required' => $vaccine['doses'],
            'administered_date' => $administeredDate,
            'next_due_date' => $doseNumber < $vaccine['doses']
                ? fake()->dateTimeBetween($administeredDate, '+1 year')
                : null,
            'administration_site' => fake()->randomElement([
                'left_arm',
                'right_arm',
                'left_thigh',
                'right_thigh',
            ]),
            'administered_by' => \App\Models\User::factory(),
            'adverse_reactions' => fake()->optional(0.2)->sentence(),
            'notes' => fake()->optional(0.3)->sentence(),
        ];
    }
}
