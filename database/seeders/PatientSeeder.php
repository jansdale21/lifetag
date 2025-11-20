<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing patients and related data
        DB::table('patient_parent_links')->delete();
        DB::table('nfc_tags')->delete();
        DB::table('patients')->delete();

        // Create 50 patients
        Patient::factory(50)->create()->each(function ($patient) {
            // Create NFC tag for 60% of patients
            if (rand(1, 100) <= 60) {
                $patient->nfcTag()->create([
                    'tag_uid' => 'NFC'.str_pad($patient->id, 8, '0', STR_PAD_LEFT),
                    'is_active' => true,
                    'last_scanned_at' => rand(1, 100) <= 50 ? now()->subDays(rand(1, 30)) : null,
                ]);
            }
        });
    }
}
