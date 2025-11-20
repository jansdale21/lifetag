<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            // Remove vaccination-specific fields
            $table->dropColumn(['vaccination_name', 'vaccination_date', 'next_vaccination_date']);
        });

        // Update record_type enum to remove 'vaccination'
        // Note: This only works for MySQL, SQLite doesn't support ENUM modification
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE medical_records MODIFY COLUMN record_type ENUM('consultation', 'prescription', 'other') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            // Restore vaccination fields
            $table->string('vaccination_name')->nullable();
            $table->date('vaccination_date')->nullable();
            $table->date('next_vaccination_date')->nullable();
        });

        // Restore original enum with 'vaccination'
        // Note: This only works for MySQL, SQLite doesn't support ENUM modification
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE medical_records MODIFY COLUMN record_type ENUM('consultation', 'vaccination', 'prescription', 'lab_result', 'other') NOT NULL");
        }
    }
};
