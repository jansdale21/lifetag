<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vaccination extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'visit_id',
        'vaccine_name',
        'vaccine_manufacturer',
        'batch_number',
        'dose_number',
        'total_doses_required',
        'administered_date',
        'next_due_date',
        'administration_site',
        'administered_by',
        'adverse_reactions',
        'notes',
        'inventory_item_id',
    ];

    protected function casts(): array
    {
        return [
            'administered_date' => 'date',
            'next_due_date' => 'date',
            'dose_number' => 'integer',
            'total_doses_required' => 'integer',
        ];
    }

    /**
     * Get the patient that received this vaccination
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the appointment associated with this vaccination
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    /**
     * Get the visit during which this vaccination was administered
     */
    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    /**
     * Get the user who administered this vaccination
     */
    public function administeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administered_by');
    }

    /**
     * Get the user who administered this vaccination (alias for views)
     */
    public function administrator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administered_by');
    }

    /**
     * Check if this is a multi-dose vaccine
     */
    public function isMultiDose(): bool
    {
        return $this->total_doses_required > 1;
    }

    /**
     * Check if vaccination series is complete
     */
    public function isSeriesComplete(): bool
    {
        return $this->dose_number >= $this->total_doses_required;
    }

    /**
     * Check if next dose is due
     */
    public function isNextDoseDue(): bool
    {
        return $this->next_due_date && $this->next_due_date->isPast();
    }
}
