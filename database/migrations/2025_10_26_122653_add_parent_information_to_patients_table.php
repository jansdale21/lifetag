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
        Schema::table('patients', function (Blueprint $table) {
            $table->string('mother_name')->nullable()->after('medical_notes');
            $table->string('mother_contact_number')->nullable()->after('mother_name');
            $table->string('father_name')->nullable()->after('mother_contact_number');
            $table->string('father_contact_number')->nullable()->after('father_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'mother_name',
                'mother_contact_number',
                'father_name',
                'father_contact_number',
            ]);
        });
    }
};
