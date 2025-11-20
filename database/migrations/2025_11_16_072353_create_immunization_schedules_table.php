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
        Schema::create('immunization_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('vaccine_name');
            $table->text('description')->nullable();
            $table->integer('dose_number')->default(1);
            $table->integer('total_doses');
            $table->string('recommended_age'); // e.g., "At birth", "2 months", "12-15 months"
            $table->integer('min_age_days')->nullable(); // Minimum age in days
            $table->integer('max_age_days')->nullable(); // Maximum age in days for this dose
            $table->integer('interval_days')->nullable(); // Days after previous dose
            $table->string('route')->nullable(); // IM, Oral, Subcutaneous
            $table->string('site')->nullable(); // Administration site
            $table->text('notes')->nullable();
            $table->boolean('is_required')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('vaccine_name');
            $table->index(['vaccine_name', 'dose_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('immunization_schedules');
    }
};
