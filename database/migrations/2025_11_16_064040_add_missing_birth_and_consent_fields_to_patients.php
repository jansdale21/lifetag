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
            // Guardian/Consent Information (only missing fields)
            $table->string('guardian_relationship')->nullable()->after('contact_number')->comment('Mother, father, legal guardian');
            $table->boolean('consent_given')->default(false)->after('guardian_relationship');
            $table->timestamp('consent_date')->nullable()->after('consent_given');
            $table->string('consent_method')->nullable()->after('consent_date')->comment('in-person, digital, phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'guardian_relationship',
                'consent_given',
                'consent_date',
                'consent_method',
            ]);
        });
    }
};
