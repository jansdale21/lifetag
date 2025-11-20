<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class InventoryMovement extends Model
{
    protected $fillable = [
        'inventory_item_id',
        'type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'reason',
        'reference_type',
        'reference_id',
        'unit_cost',
        'total_cost',
        'transaction_date',
        'performed_by',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'quantity_before' => 'integer',
        'quantity_after' => 'integer',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    /**
     * Relationships
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scopes
     */
    public function scopeStockIn($query)
    {
        return $query->where('type', 'in');
    }

    public function scopeStockOut($query)
    {
        return $query->where('type', 'out');
    }

    public function scopeAdjustments($query)
    {
        return $query->where('type', 'adjustment');
    }

    public function scopeExpired($query)
    {
        return $query->where('type', 'expired');
    }

    public function scopeDamaged($query)
    {
        return $query->where('type', 'damaged');
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('transaction_date', '>=', now()->subDays($days));
    }

    /**
     * Accessors
     */
    public function getMovementTypeColorAttribute(): string
    {
        return match ($this->type) {
            'in' => 'green',
            'out' => 'blue',
            'adjustment' => 'yellow',
            'expired' => 'red',
            'damaged' => 'orange',
            'returned' => 'purple',
            default => 'gray',
        };
    }

    public function getMovementTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'in' => 'Stock In',
            'out' => 'Stock Out',
            'adjustment' => 'Adjustment',
            'expired' => 'Expired',
            'damaged' => 'Damaged',
            'returned' => 'Returned',
            default => ucfirst($this->type),
        };
    }

    public function getAbsoluteQuantityAttribute(): int
    {
        return abs($this->quantity);
    }
}
