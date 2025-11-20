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
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('source_visit_id')->nullable()->after('parent_user_id')->constrained('visits')->onDelete('set null');
            $table->index('source_visit_id', 'idx_appointment_source_visit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['source_visit_id']);
            $table->dropIndex('idx_appointment_source_visit');
            $table->dropColumn('source_visit_id');
        });
    }
};
