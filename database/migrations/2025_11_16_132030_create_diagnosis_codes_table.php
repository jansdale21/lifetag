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
        Schema::create('diagnosis_codes', function (Blueprint $table) {
            $table->id();
            $table->string('icd10_code', 10)->unique(); // e.g., J06.9, A09, etc.
            $table->string('description'); // Full diagnosis name
            $table->string('short_description')->nullable(); // Shorter version for UI
            $table->string('category', 50)->nullable(); // e.g., Respiratory, Infectious, etc.
            $table->boolean('is_common')->default(false); // Flag for frequently used diagnoses
            $table->integer('usage_count')->default(0); // Track how often used
            $table->timestamps();

            $table->index(['is_common', 'category']);
            $table->index('usage_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnosis_codes');
    }
};
