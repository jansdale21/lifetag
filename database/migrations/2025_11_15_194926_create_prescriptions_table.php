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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('visit_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('prescribed_by')->constrained('users');

            // Medication Information
            $table->string('medication_name');
            $table->string('generic_name')->nullable();
            $table->string('form'); // tablet, syrup, suspension, injection, etc.
            $table->string('strength'); // e.g., 500mg, 5mg/5ml
            $table->string('route'); // oral, topical, IV, IM, etc.

            // Dosage Instructions
            $table->string('dosage'); // e.g., "1 tablet", "5ml"
            $table->string('frequency'); // e.g., "twice daily", "every 6 hours"
            $table->integer('duration_days')->nullable(); // how many days to take
            $table->text('instructions')->nullable(); // special instructions
            $table->string('timing')->nullable(); // before meals, after meals, etc.

            // Quantity & Refills
            $table->integer('quantity'); // number of units to dispense
            $table->string('unit')->default('tablet'); // tablet, bottle, tube, etc.
            $table->integer('refills')->default(0);

            // Additional Information
            $table->text('indication')->nullable(); // reason for prescription
            $table->text('warnings')->nullable(); // warnings or contraindications
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('patient_id');
            $table->index('visit_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
