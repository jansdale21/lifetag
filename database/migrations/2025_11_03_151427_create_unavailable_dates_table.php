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
        Schema::create('unavailable_dates', function (Blueprint $table) {
            $table->id();
            $table->date('unavailable_date');
            $table->time('start_time')->nullable(); // If null, entire day is unavailable
            $table->time('end_time')->nullable();
            $table->string('reason', 255)->nullable();
            $table->enum('type', ['full_day', 'time_slot'])->default('full_day');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            // Index for quick date lookups
            $table->index(['unavailable_date', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unavailable_dates');
    }
};
