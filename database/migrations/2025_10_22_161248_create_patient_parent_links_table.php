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
        Schema::create('patient_parent_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('parent_user_id')->constrained('users')->onDelete('cascade');
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->enum('verification_method', ['admin_approval', 'nfc_scan', 'parent_self_registration', 'otp_email'])->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null'); // admin who approved
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['patient_id', 'parent_user_id'], 'unique_patient_parent');
            $table->index('verification_status', 'idx_link_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_parent_links');
    }
};
