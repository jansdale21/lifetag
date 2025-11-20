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
        Schema::table('nfc_tags', function (Blueprint $table) {
            // Drop the old string column
            $table->dropColumn('last_scanned_by');
        });

        Schema::table('nfc_tags', function (Blueprint $table) {
            // Add new foreign key column
            $table->foreignId('last_scanned_by')->nullable()->after('last_scanned_at')->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nfc_tags', function (Blueprint $table) {
            // Drop the foreign key constraint and column
            $table->dropForeign(['last_scanned_by']);
            $table->dropColumn('last_scanned_by');
        });

        Schema::table('nfc_tags', function (Blueprint $table) {
            // Restore the old string column
            $table->string('last_scanned_by')->nullable()->after('last_scanned_at');
        });
    }
};
