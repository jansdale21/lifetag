<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChiefComplaint extends Model
{
    protected $fillable = [
        'complaint',
        'description',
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
     * Scope for common complaints
     */
    public function scopeCommon($query)
    {
        return $query->where('is_common', true)->orderBy('usage_count', 'desc');
    }

    /**
     * Scope for searching
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('complaint', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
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
