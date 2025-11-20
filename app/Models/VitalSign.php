<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VitalSign extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'visit_id',
        'measurement_datetime',
        'temperature',
        'pulse_rate',
        'respiratory_rate',
        'blood_pressure',
        'oxygen_saturation',
        'notes',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'measurement_datetime' => 'datetime',
            'temperature' => 'decimal:1',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Check if temperature is elevated (fever)
     */
    public function hasFever(): bool
    {
        return $this->temperature && $this->temperature >= 37.5;
    }

    /**
     * Check if oxygen saturation is low
     */
    public function hasLowOxygenSaturation(): bool
    {
        return $this->oxygen_saturation && $this->oxygen_saturation < 95;
    }
}
