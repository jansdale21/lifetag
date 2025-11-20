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
            // SOAP Format Fields
            $table->text('subjective')->nullable()->comment('Chief complaint, symptom duration, parental concern');
            $table->text('objective')->nullable()->comment('Vitals, growth measurements, exam findings');
            $table->text('assessment')->nullable()->comment('Diagnosis (ICD-10), clinical impression');
            $table->text('plan')->nullable()->comment('Treatment, advice, follow-up, referral');

            // Additional consultation fields
            $table->string('appointment_type')->nullable()->comment('routine, sick visit, vaccination, etc.');
            $table->text('parent_notes_questions')->nullable()->comment('From parent portal');
            $table->dateTime('email_reminder_sent_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropColumn([
                'subjective',
                'objective',
                'assessment',
                'plan',
                'appointment_type',
                'parent_notes_questions',
                'email_reminder_sent_at',
            ]);
        });
    }
};
