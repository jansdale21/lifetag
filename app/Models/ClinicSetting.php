<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSetting extends Model
{
    protected $fillable = [
        'clinic_name',
        'clinic_address',
        'clinic_phone',
        'clinic_email',
        'doctor_name',
        'doctor_license_number',
        'doctor_ptr_number',
        'doctor_s2_license',
        'clinic_logo_path',
        'doctor_signature_path',
    ];

    public static function get()
    {
        return self::first() ?? new self([
            'clinic_name' => 'LifeTag Pediatric Clinic',
            'clinic_address' => 'Blk 22 Lot 38 NHA Pandacaqui, Mexico, Pampanga',
            'clinic_phone' => '09701672828',
            'clinic_email' => 'lifetag.emr@gmail.com',
            'doctor_name' => 'Jansdale S. Yusi',
            'doctor_license_number' => 'PRC-1234567',
            'doctor_ptr_number' => 'PTR-2024-001',
            'doctor_s2_license' => 'S2-2024-001',
        ]);
    }
}
