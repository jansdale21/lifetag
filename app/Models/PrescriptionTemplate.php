<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrescriptionTemplate extends Model
{
    protected $fillable = [
        'name',
        'category',
        'age_group',
        'medication_name',
        'generic_name',
        'form',
        'strength',
        'route',
        'dosage_instruction',
        'frequency',
        'duration_days',
        'instructions',
        'timing',
        'default_unit',
        'default_refills',
        'common_warnings',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByAgeGroup($query, $ageGroup)
    {
        return $query->where('age_group', $ageGroup);
    }
}
