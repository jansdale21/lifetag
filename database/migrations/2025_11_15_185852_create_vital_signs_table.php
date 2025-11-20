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
        Schema::create('vital_signs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('visit_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('measurement_datetime');

            // Vital signs measurements
            $table->decimal('temperature', 4, 1)->nullable()->comment('in Celsius');
            $table->integer('pulse_rate')->nullable()->comment('beats per minute');
            $table->integer('respiratory_rate')->nullable()->comment('breaths per minute');
            $table->string('blood_pressure')->nullable()->comment('systolic/diastolic for older children');
            $table->integer('oxygen_saturation')->nullable()->comment('SpO2 percentage, optional for respiratory cases');

            // Context and notes
            $table->text('notes')->nullable()->comment('Any observations or context');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['patient_id', 'measurement_datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vital_signs');
    }
};
