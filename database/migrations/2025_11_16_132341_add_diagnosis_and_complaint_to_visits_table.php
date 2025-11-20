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
        Schema::table('visits', function (Blueprint $table) {
            $table->foreignId('diagnosis_code_id')->nullable()->after('plan')->constrained('diagnosis_codes')->nullOnDelete();
            $table->foreignId('chief_complaint_id')->nullable()->after('diagnosis_code_id')->constrained('chief_complaints')->nullOnDelete();

            $table->index('diagnosis_code_id');
            $table->index('chief_complaint_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropForeign(['diagnosis_code_id']);
            $table->dropForeign(['chief_complaint_id']);
            $table->dropColumn(['diagnosis_code_id', 'chief_complaint_id']);
        });
    }
};
