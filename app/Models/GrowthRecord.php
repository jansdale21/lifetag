<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'visit_id',
        'measurement_date',
        'weight',
        'height',
        'head_circumference',
        'bmi',
        'weight_for_age_percentile',
        'height_for_age_percentile',
        'weight_for_height_percentile',
        'bmi_for_age_percentile',
        'head_circumference_percentile',
        'developmental_milestones',
        'nutrition_notes',
        'behavior_sleep_notes',
        'recorded_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'measurement_date' => 'date',
            'weight' => 'decimal:2',
            'height' => 'decimal:2',
            'head_circumference' => 'decimal:2',
            'bmi' => 'decimal:2',
            'weight_for_age_percentile' => 'decimal:2',
            'height_for_age_percentile' => 'decimal:2',
            'weight_for_height_percentile' => 'decimal:2',
            'bmi_for_age_percentile' => 'decimal:2',
            'head_circumference_percentile' => 'decimal:2',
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
     * Calculate BMI from weight and height
     */
    public function calculateBmi(): ?float
    {
        if ($this->weight && $this->height) {
            $heightInMeters = $this->height / 100;

            return round($this->weight / ($heightInMeters * $heightInMeters), 2);
        }

        return null;
    }
}
