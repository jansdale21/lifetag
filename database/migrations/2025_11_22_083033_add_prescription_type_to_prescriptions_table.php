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
        Schema::table('prescriptions', function (Blueprint $table) {
            // Add prescription_type to distinguish between inventory and custom prescriptions
            $table->enum('prescription_type', ['inventory', 'custom'])->default('inventory')->after('prescribed_by');

            // Add is_custom boolean for easier querying
            $table->boolean('is_custom')->default(false)->after('prescription_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropColumn(['prescription_type', 'is_custom']);
        });
    }
};
