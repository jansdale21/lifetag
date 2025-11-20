<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `patient_parent_links` MODIFY `verification_method` ENUM('admin_approval', 'nfc_scan', 'parent_self_registration', 'otp_email') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `patient_parent_links` MODIFY `verification_method` ENUM('admin_approval', 'nfc_scan') NULL");
    }
};
