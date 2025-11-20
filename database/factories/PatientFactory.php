<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'date_of_birth' => fake()->dateTimeBetween('-18 years', '-1 month'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'contact_number' => fake()->phoneNumber(),
            'address_line_1' => fake()->streetAddress(),
            'address_line_2' => fake()->optional(0.3)->secondaryAddress(),
            'barangay' => fake()->optional(0.8)->city(),
            'city' => fake()->city(),
            'province' => fake()->optional(0.8)->state(),
            'postal_code' => fake()->optional(0.7)->postcode(),
            'country' => 'Philippines',
            'email' => fake()->optional(0.5)->email(),
            'verification_status' => 'verified',
            'created_via_appointment' => fake()->boolean(30),
            'nfc_optional' => true,
            'medical_notes' => fake()->optional(0.3)->sentence(),
            'height' => fake()->optional(0.7)->randomFloat(2, 50, 180),
            'weight' => fake()->optional(0.7)->randomFloat(2, 3, 100),
            'mother_name' => fake()->optional(0.7)->name('female'),
            'mother_contact_number' => fake()->optional(0.6)->phoneNumber(),
            'father_name' => fake()->optional(0.7)->name('male'),
            'father_contact_number' => fake()->optional(0.6)->phoneNumber(),
            // Birth & Neonatal Information
            'birth_weight' => fake()->optional(0.6)->randomFloat(2, 2.0, 5.0),
            'birth_length' => fake()->optional(0.6)->randomFloat(2, 45, 55),
            'birth_head_circumference' => fake()->optional(0.6)->randomFloat(2, 30, 38),
            'gestational_age_weeks' => fake()->optional(0.6)->numberBetween(35, 42),
            'delivery_type' => fake()->optional(0.6)->randomElement(['normal', 'cesarean', 'assisted']),
            'apgar_score_1min' => fake()->optional(0.5)->randomElement([7.0, 7.5, 8.0, 8.5, 9.0, 9.5]),
            'apgar_score_5min' => fake()->optional(0.5)->randomElement([8.0, 8.5, 9.0, 9.5]),
            'feeding_type_at_birth' => fake()->optional(0.5)->randomElement(['breastfed', 'formula', 'mixed']),
            'complications_at_birth' => fake()->optional(0.1)->sentence(),
            'newborn_screening_results' => fake()->optional(0.3)->sentence(),
            'birthplace_hospital' => fake()->optional(0.5)->company().' Hospital',
            // Medical & Family History
            'allergies' => fake()->optional(0.2)->randomElement(['None', 'Penicillin', 'Peanuts', 'Milk', 'Eggs']),
            'past_illnesses' => fake()->optional(0.3)->randomElement(['None', 'Measles', 'Chickenpox', 'Common cold']),
            'hospitalizations_surgeries' => fake()->optional(0.1)->sentence(),
            'chronic_conditions' => fake()->optional(0.1)->randomElement(['None', 'Asthma', 'Allergic rhinitis']),
            'family_history' => fake()->optional(0.3)->randomElement(['None known', 'Hypertension in family', 'Diabetes in family']),
            'current_medications' => fake()->optional(0.1)->sentence(),
        ];
    }
}
