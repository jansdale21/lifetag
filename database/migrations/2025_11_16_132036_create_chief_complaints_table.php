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
        Schema::create('chief_complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint'); // e.g., Fever, Cough, Rash
            $table->text('description')->nullable(); // Additional details about the complaint
            $table->string('category', 50)->nullable(); // e.g., Respiratory, Gastrointestinal, etc.
            $table->boolean('is_common')->default(true); // Flag for frequently seen complaints
            $table->integer('usage_count')->default(0); // Track how often selected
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
        Schema::dropIfExists('chief_complaints');
    }
};
