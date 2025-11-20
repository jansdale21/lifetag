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
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->foreignId('visit_id')->nullable()->after('appointment_id')->constrained('visits')->onDelete('set null');
            $table->index('visit_id', 'idx_vaccination_visit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->dropForeign(['visit_id']);
            $table->dropIndex('idx_vaccination_visit');
            $table->dropColumn('visit_id');
        });
    }
};
