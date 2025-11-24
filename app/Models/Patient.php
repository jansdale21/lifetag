<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'blood_type',
        'contact_number',
        'address_line_1',
        'address_line_2',
        'barangay',
        'city',
        'province',
        'postal_code',
        'country',
        'email',
        'parent_email',
        'verification_status',
        'created_via_appointment',
        'parent_created',
        'pending_admin_review',
        'admin_reviewed_at',
        'admin_reviewed_by',
        'nfc_optional',
        'medical_notes',
        'height',
        'weight',
        'mother_name',
        'mother_contact_number',
        'father_name',
        'father_contact_number',
        // Guardian & Consent
        'guardian_relationship',
        'consent_given',
        'consent_date',
        'consent_method',
        // Birth & Neonatal Information
        'birth_weight',
        'birth_length',
        'birth_head_circumference',
        'gestational_age_weeks',
        'delivery_type',
        'apgar_score_1min',
        'apgar_score_5min',
        'feeding_type_at_birth',
        'complications_at_birth',
        'newborn_screening_results',
        'birthplace_hospital',
        // Medical & Family History
        'allergies',
        'past_illnesses',
        'hospitalizations_surgeries',
        'chronic_conditions',
        'family_history',
        'current_medications',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'created_via_appointment' => 'boolean',
            'parent_created' => 'boolean',
            'pending_admin_review' => 'boolean',
            'admin_reviewed_at' => 'datetime',
            'nfc_optional' => 'boolean',
            'consent_given' => 'boolean',
            'consent_date' => 'datetime',
            'height' => 'decimal:2',
            'weight' => 'decimal:2',
            'birth_weight' => 'decimal:2',
            'birth_length' => 'decimal:2',
            'birth_head_circumference' => 'decimal:2',
            'apgar_score_1min' => 'decimal:1',
            'apgar_score_5min' => 'decimal:1',
        ];
    }

    // Relationships
    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function nfcTag(): HasOne
    {
        return $this->hasOne(NfcTag::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function parentLinks(): HasMany
    {
        return $this->hasMany(PatientParentLink::class);
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'patient_parent_links', 'patient_id', 'parent_user_id')
            ->withPivot('verification_status', 'verification_method', 'verified_at')
            ->wherePivotNull('deleted_at')
            ->withTimestamps();
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    // Accessors
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
