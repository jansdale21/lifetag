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
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->string('form')->nullable()->after('generic_name'); // tablet, syrup, suspension, etc.
            $table->string('strength')->nullable()->after('form'); // 500mg, 250mg/5ml, etc.
            $table->string('route')->default('oral')->after('strength'); // oral, topical, injection, etc.
            $table->integer('duration_days')->nullable()->after('duration'); // duration in days
            $table->string('timing')->nullable()->after('frequency'); // after meals, before bed, etc.
            $table->date('start_date')->nullable()->after('prescribed_date');
            $table->date('end_date')->nullable()->after('start_date');
            $table->boolean('is_active')->default(true)->after('is_custom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropColumn(['form', 'strength', 'route', 'duration_days', 'timing', 'start_date', 'end_date', 'is_active']);
        });
    }
};
