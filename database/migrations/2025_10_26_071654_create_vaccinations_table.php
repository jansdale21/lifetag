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
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->onDelete('set null');
            $table->string('vaccine_name'); // e.g., "MMR", "Hepatitis B", "COVID-19"
            $table->string('vaccine_manufacturer')->nullable(); // e.g., "Pfizer", "Moderna", "Sanofi"
            $table->string('batch_number')->nullable();
            $table->integer('dose_number')->default(1); // 1st dose, 2nd dose, booster
            $table->integer('total_doses_required')->default(1);
            $table->date('administered_date');
            $table->date('next_due_date')->nullable();
            $table->string('administration_site')->nullable(); // e.g., "left_arm", "right_thigh"
            $table->foreignId('administered_by')->constrained('users')->onDelete('cascade');
            $table->text('adverse_reactions')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('patient_id', 'idx_vaccination_patient');
            $table->index('vaccine_name', 'idx_vaccination_name');
            $table->index('administered_date', 'idx_vaccination_date');
            $table->index('next_due_date', 'idx_vaccination_next_due');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};
