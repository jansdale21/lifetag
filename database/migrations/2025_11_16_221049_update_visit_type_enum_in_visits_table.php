<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, change to VARCHAR to allow any value temporarily
        DB::statement("ALTER TABLE visits MODIFY COLUMN visit_type VARCHAR(50) NOT NULL DEFAULT 'checkup'");

        // Update existing data to match new ENUM values
        DB::statement("UPDATE visits SET visit_type = 'checkup' WHERE visit_type IN ('scheduled', 'walk-in')");

        // Then modify to the new ENUM
        DB::statement("ALTER TABLE visits MODIFY COLUMN visit_type ENUM('checkup', 'sick_visit', 'vaccination', 'follow_up', 'consultation') NOT NULL DEFAULT 'checkup'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE visits MODIFY COLUMN visit_type ENUM('scheduled', 'walk-in') NOT NULL DEFAULT 'scheduled'");
    }
};
