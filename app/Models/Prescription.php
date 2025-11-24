<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id',
        'visit_id',
        'prescribed_by',
        'prescription_type',
        'is_custom',
        'medication_name',
        'generic_name',
        'form',
        'strength',
        'route',
        'dosage',
        'frequency',
        'duration_days',
        'instructions',
        'timing',
        'quantity',
        'unit',
        'refills',
        'indication',
        'warnings',
        'start_date',
        'end_date',
        'is_active',
        'inventory_item_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'is_custom' => 'boolean',
        'quantity' => 'integer',
        'duration_days' => 'integer',
        'refills' => 'integer',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function prescriber(): BelongsTo
    {
        return $this->belongsTo(User::class, 'prescribed_by');
    }

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    /**
     * Scopes
     */
    public function scopeInventoryBased($query)
    {
        return $query->where('prescription_type', 'inventory');
    }

    public function scopeCustom($query)
    {
        return $query->where('prescription_type', 'custom');
    }

    /**
     * Accessors
     */
    public function getIsInventoryBasedAttribute(): bool
    {
        return $this->prescription_type === 'inventory';
    }

    public function getSourceTypeAttribute(): string
    {
        return $this->is_custom ? 'Custom Prescription' : 'Inventory Item';
    }
}
