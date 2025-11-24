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
        Schema::table('unavailable_dates', function (Blueprint $table) {
            $table->foreignId('appointment_slot_id')->nullable()->after('type')->constrained('appointment_slots')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('unavailable_dates', function (Blueprint $table) {
            $table->dropForeign(['appointment_slot_id']);
            $table->dropColumn('appointment_slot_id');
        });
    }
};
