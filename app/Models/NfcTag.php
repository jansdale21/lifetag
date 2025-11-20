<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class NfcTag extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tag_uid',
        'patient_id',
        'is_active',
        'status',
        'assigned_at',
        'assigned_by',
        'last_scanned_at',
        'last_scanned_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'assigned_at' => 'datetime',
            'last_scanned_at' => 'datetime',
        ];
    }

    // Relationships
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function lastScannedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_scanned_by');
    }
}
