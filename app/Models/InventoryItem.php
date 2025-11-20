<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type',
        'name',
        'brand',
        'generic_name',
        'category',
        'dosage_form',
        'strength',
        'description',
        'quantity_in_stock',
        'minimum_stock_level',
        'unit',
        'batch_number',
        'manufacture_date',
        'expiry_date',
        'unit_cost',
        'selling_price',
        'supplier_name',
        'supplier_contact',
        'storage_location',
        'storage_requirements',
        'handling_instructions',
        'is_active',
        'requires_prescription',
        'is_controlled_substance',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'manufacture_date' => 'date',
        'expiry_date' => 'date',
        'unit_cost' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'is_active' => 'boolean',
        'requires_prescription' => 'boolean',
        'is_controlled_substance' => 'boolean',
        'quantity_in_stock' => 'integer',
        'minimum_stock_level' => 'integer',
    ];

    /**
     * Relationships
     */
    public function movements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeMedicines($query)
    {
        return $query->where('type', 'medicine');
    }

    public function scopeVitamins($query)
    {
        return $query->where('type', 'vitamin');
    }

    public function scopeVaccines($query)
    {
        return $query->where('type', 'vaccine');
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('quantity_in_stock', '<=', 'minimum_stock_level');
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('expiry_date', '<=', now()->addDays($days))
            ->where('expiry_date', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    /**
     * Accessors & Mutators
     */
    public function getIsLowStockAttribute(): bool
    {
        return $this->quantity_in_stock <= $this->minimum_stock_level;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date < now();
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        if (! $this->expiry_date) {
            return false;
        }

        return $this->expiry_date >= now() && $this->expiry_date <= now()->addDays(30);
    }

    public function getDaysUntilExpiryAttribute(): ?int
    {
        return $this->expiry_date ? now()->diffInDays($this->expiry_date, false) : null;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->is_expired) {
            return 'expired';
        }

        if ($this->quantity_in_stock === 0) {
            return 'out_of_stock';
        }

        if ($this->is_low_stock) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    public function getStockStatusColorAttribute(): string
    {
        return match ($this->stock_status) {
            'expired' => 'red',
            'out_of_stock' => 'red',
            'low_stock' => 'yellow',
            'in_stock' => 'green',
        };
    }

    public function getFullNameAttribute(): string
    {
        $parts = [$this->name];

        if ($this->brand) {
            $parts[] = "({$this->brand})";
        }

        if ($this->strength) {
            $parts[] = $this->strength;
        }

        return implode(' ', $parts);
    }

    /**
     * Helper Methods
     */
    public function addStock(int $quantity, User $user, ?string $reason = null, ?array $data = []): InventoryMovement
    {
        return $this->recordMovement('in', $quantity, $user, $reason, $data);
    }

    public function removeStock(int $quantity, User $user, ?string $reason = null, ?array $data = []): InventoryMovement
    {
        return $this->recordMovement('out', $quantity, $user, $reason, $data);
    }

    public function adjustStock(int $newQuantity, User $user, ?string $reason = null): InventoryMovement
    {
        $difference = $newQuantity - $this->quantity_in_stock;

        return $this->recordMovement('adjustment', $difference, $user, $reason);
    }

    public function markAsExpired(User $user, ?int $quantity = null): InventoryMovement
    {
        $qty = $quantity ?? $this->quantity_in_stock;

        return $this->recordMovement('expired', -$qty, $user, 'Item marked as expired');
    }

    public function markAsDamaged(int $quantity, User $user, ?string $reason = null): InventoryMovement
    {
        return $this->recordMovement('damaged', -$quantity, $user, $reason ?? 'Item damaged');
    }

    protected function recordMovement(string $type, int $quantity, User $user, ?string $reason = null, ?array $data = []): InventoryMovement
    {
        $quantityBefore = $this->quantity_in_stock;
        $quantityAfter = $quantityBefore + $quantity;

        // Update stock level
        $this->update(['quantity_in_stock' => $quantityAfter]);

        // Create movement record
        return $this->movements()->create([
            'type' => $type,
            'quantity' => $quantity,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $quantityAfter,
            'reason' => $reason,
            'reference_type' => $data['reference_type'] ?? null,
            'reference_id' => $data['reference_id'] ?? null,
            'unit_cost' => $data['unit_cost'] ?? $this->unit_cost,
            'total_cost' => $data['total_cost'] ?? ($this->unit_cost * abs($quantity)),
            'transaction_date' => $data['transaction_date'] ?? now(),
            'performed_by' => $user->id,
            'notes' => $data['notes'] ?? null,
        ]);
    }
}
