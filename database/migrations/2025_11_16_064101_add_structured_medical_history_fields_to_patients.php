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
            // Structured Medical History Fields - add without 'after' clause to avoid missing column error
            if (! Schema::hasColumn('patients', 'past_illnesses')) {
                $table->text('past_illnesses')->nullable()->comment('Measles, chickenpox, asthma, etc.');
            }
            if (! Schema::hasColumn('patients', 'hospitalizations_surgeries')) {
                $table->text('hospitalizations_surgeries')->nullable()->comment('With dates and reasons');
            }
            if (! Schema::hasColumn('patients', 'chronic_conditions')) {
                $table->text('chronic_conditions')->nullable()->comment('e.g., asthma, diabetes, congenital issues');
            }
            if (! Schema::hasColumn('patients', 'family_history')) {
                $table->text('family_history')->nullable()->comment('Hypertension, asthma, genetic disorders');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'past_illnesses',
                'hospitalizations_surgeries',
                'chronic_conditions',
                'family_history',
            ]);
        });
    }
};
