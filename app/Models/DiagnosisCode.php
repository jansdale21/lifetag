<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiagnosisCode extends Model
{
    protected $fillable = [
        'icd10_code',
        'description',
        'short_description',
        'category',
        'is_common',
        'usage_count',
    ];

    protected function casts(): array
    {
        return [
            'is_common' => 'boolean',
            'usage_count' => 'integer',
        ];
    }

    /**
     * Scope for common diagnoses
     */
    public function scopeCommon($query)
    {
        return $query->where('is_common', true)->orderBy('usage_count', 'desc');
    }

    /**
     * Scope for searching by code or description
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('icd10_code', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%");
        });
    }

    /**
     * Increment usage counter
     */
    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }
}
