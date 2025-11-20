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
        Schema::create('growth_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('visit_id')->nullable()->constrained()->nullOnDelete();
            $table->date('measurement_date');

            // Growth measurements
            $table->decimal('weight', 5, 2)->nullable()->comment('in kg');
            $table->decimal('height', 6, 2)->nullable()->comment('in cm');
            $table->decimal('head_circumference', 5, 2)->nullable()->comment('in cm, especially for infants');
            $table->decimal('bmi', 5, 2)->nullable()->comment('auto-calculated');

            // WHO percentiles (auto-calculated based on age and sex)
            $table->decimal('weight_for_age_percentile', 5, 2)->nullable();
            $table->decimal('height_for_age_percentile', 5, 2)->nullable();
            $table->decimal('weight_for_height_percentile', 5, 2)->nullable();
            $table->decimal('bmi_for_age_percentile', 5, 2)->nullable();
            $table->decimal('head_circumference_percentile', 5, 2)->nullable();

            // Developmental & nutrition notes
            $table->text('developmental_milestones')->nullable()->comment('Can crawl, talk, walk, sit, etc.');
            $table->text('nutrition_notes')->nullable()->comment('Appetite, dietary habits, feeding issues');
            $table->text('behavior_sleep_notes')->nullable()->comment('For developmental monitoring');

            // Who recorded this
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['patient_id', 'measurement_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('growth_records');
    }
};
