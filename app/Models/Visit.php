<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'visit_date',
        'check_in_time',
        'check_out_time',
        'visit_type',
        'status',
        'logged_by',
        'notes',
        // SOAP format fields
        'subjective',
        'objective',
        'assessment',
        'plan',
        'appointment_type',
        'parent_notes_questions',
        'email_reminder_sent_at',
        // ICD-10 coding
        'diagnosis_code_id',
        'chief_complaint_id',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'check_in_time' => 'datetime:H:i',
            'check_out_time' => 'datetime:H:i',
            'email_reminder_sent_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }

    public function growthRecords(): HasMany
    {
        return $this->hasMany(GrowthRecord::class);
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class);
    }

    public function vaccinations(): HasMany
    {
        return $this->hasMany(Vaccination::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function followUpAppointment(): HasMany
    {
        return $this->hasMany(Appointment::class, 'source_visit_id');
    }

    public function diagnosisCode(): BelongsTo
    {
        return $this->belongsTo(DiagnosisCode::class);
    }

    public function chiefComplaint(): BelongsTo
    {
        return $this->belongsTo(ChiefComplaint::class);
    }

    // Many-to-many relationships for multiple codes/complaints
    public function diagnosisCodes(): BelongsToMany
    {
        return $this->belongsToMany(DiagnosisCode::class, 'visit_diagnosis_codes')
            ->withTimestamps();
    }

    public function chiefComplaints(): BelongsToMany
    {
        return $this->belongsToMany(ChiefComplaint::class, 'visit_chief_complaints')
            ->withTimestamps();
    }
}
