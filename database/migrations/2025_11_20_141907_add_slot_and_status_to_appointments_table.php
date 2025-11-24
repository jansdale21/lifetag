<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Add slot reference
            $table->foreignId('appointment_slot_id')->nullable()->after('parent_user_id')->constrained('appointment_slots')->onDelete('set null');

            // Update status enum to include new statuses
            $table->dropColumn('status');
        });

        // Re-add status column with new values
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('status', [
                'pending',           // Parent booked, awaiting approval
                'confirmed',         // Approved by staff
                'checked_in',        // Patient arrived via kiosk/NFC
                'in_consultation',   // Doctor started consultation
                'completed',         // Visit finished
                'cancelled',          // Cancelled by parent or staff
            ])->default('pending')->after('appointment_slot_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['appointment_slot_id']);
            $table->dropColumn('appointment_slot_id');
            $table->dropColumn('status');
        });

        // Restore old status enum
        Schema::table('appointments', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'completed', 'cancelled'])->default('pending');
        });
    }
};
