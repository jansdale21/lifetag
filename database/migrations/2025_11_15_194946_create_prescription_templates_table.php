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
        Schema::create('prescription_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // template name e.g., "Fever - Paracetamol"
            $table->string('category')->nullable(); // fever, infection, pain, allergy, etc.
            $table->string('age_group')->nullable(); // infant, toddler, child, adolescent

            // Medication Information
            $table->string('medication_name');
            $table->string('generic_name')->nullable();
            $table->string('form');
            $table->string('strength');
            $table->string('route');

            // Dosage Instructions (can include placeholders)
            $table->string('dosage_instruction'); // e.g., "10-15mg/kg/dose"
            $table->string('frequency');
            $table->integer('duration_days')->nullable();
            $table->text('instructions')->nullable();
            $table->string('timing')->nullable();

            // Defaults
            $table->string('default_unit')->default('tablet');
            $table->integer('default_refills')->default(0);
            $table->text('common_warnings')->nullable();

            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category');
            $table->index('age_group');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescription_templates');
    }
};
