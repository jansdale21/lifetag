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
        Schema::table('patients', function (Blueprint $table) {
            // Birth & Neonatal Information
            $table->decimal('birth_weight', 5, 2)->nullable()->comment('in kg');
            $table->decimal('birth_length', 5, 2)->nullable()->comment('in cm');
            $table->decimal('birth_head_circumference', 5, 2)->nullable()->comment('in cm');
            $table->integer('gestational_age_weeks')->nullable();
            $table->enum('delivery_type', ['normal', 'cesarean', 'assisted'])->nullable();
            $table->decimal('apgar_score_1min', 2, 1)->nullable();
            $table->decimal('apgar_score_5min', 2, 1)->nullable();
            $table->enum('feeding_type_at_birth', ['breastfed', 'formula', 'mixed'])->nullable();
            $table->text('complications_at_birth')->nullable();
            $table->text('newborn_screening_results')->nullable();
            $table->string('birthplace_hospital')->nullable();

            // Medical & Family History
            $table->text('allergies')->nullable()->comment('Drug, food, environmental');
            $table->text('past_illnesses')->nullable()->comment('Measles, chickenpox, asthma, etc.');
            $table->text('hospitalizations_surgeries')->nullable()->comment('With date and reason');
            $table->text('chronic_conditions')->nullable()->comment('Asthma, diabetes, congenital issues');
            $table->text('family_history')->nullable()->comment('Hypertension, asthma, genetic disorders');
            $table->text('current_medications')->nullable()->comment('Ongoing or recent prescriptions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'birth_weight',
                'birth_length',
                'birth_head_circumference',
                'gestational_age_weeks',
                'delivery_type',
                'apgar_score_1min',
                'apgar_score_5min',
                'feeding_type_at_birth',
                'complications_at_birth',
                'newborn_screening_results',
                'birthplace_hospital',
                'allergies',
                'past_illnesses',
                'hospitalizations_surgeries',
                'chronic_conditions',
                'family_history',
                'current_medications',
            ]);
        });
    }
};
