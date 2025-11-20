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
            // Remove fields that are now in separate tables
            $table->dropColumn(['prescription', 'diagnosis']);
        });

        // Update record_type enum to remove types that now have their own tables
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE medical_records MODIFY COLUMN record_type ENUM('consultation', 'other') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medical_records', function (Blueprint $table) {
            // Restore removed fields
            $table->text('diagnosis')->nullable();
            $table->text('prescription')->nullable();
        });

        // Restore original enum
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE medical_records MODIFY COLUMN record_type ENUM('consultation', 'vaccination', 'prescription', 'lab_result', 'other') NOT NULL");
        }
    }
};
