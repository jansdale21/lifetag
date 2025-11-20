<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Database\Seeder;

class VaccinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all patients
        $patients = Patient::all();

        if ($patients->isEmpty()) {
            $this->command->warn('No patients found. Please run PatientSeeder first.');

            return;
        }

        // Get admin users who can administer vaccines
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            $this->command->warn('No admin users found. Creating vaccinations without administered_by.');

            return;
        }

        $this->command->info('Creating vaccinations for patients...');

        // Give each patient 2-5 random vaccinations
        foreach ($patients as $patient) {
            $vaccinationCount = rand(2, 5);

            Vaccination::factory()
                ->count($vaccinationCount)
                ->create([
                    'patient_id' => $patient->id,
                    'administered_by' => $admins->random()->id,
                ]);
        }

        $totalVaccinations = Vaccination::count();
        $this->command->info("Created {$totalVaccinations} vaccinations for {$patients->count()} patients.");
    }
}
