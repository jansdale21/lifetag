<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name')->default('LifeTag Pediatric Clinic');
            $table->string('clinic_address')->nullable();
            $table->string('clinic_phone')->nullable();
            $table->string('clinic_email')->nullable();
            $table->string('doctor_name')->nullable();
            $table->string('doctor_license_number')->nullable();
            $table->string('doctor_ptr_number')->nullable();
            $table->string('doctor_s2_license')->nullable();
            $table->text('clinic_logo_path')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('clinic_settings')->insert([
            'clinic_name' => 'LifeTag Pediatric Clinic',
            'clinic_address' => 'Blk 22 Lot 38 NHA Pandacaqui, Mexico, Pampanga',
            'clinic_phone' => '09701672828',
            'clinic_email' => 'lifetag.emr@gmail.com',
            'doctor_name' => 'Jansdale S. Yusi',
            'doctor_license_number' => 'PRC-1234567',
            'doctor_ptr_number' => 'PTR-2024-001',
            'doctor_s2_license' => 'S2-2024-001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};
