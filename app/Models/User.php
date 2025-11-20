<?php

namespace App\Models;

use App\Traits\HasRolePermissions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRolePermissions, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'contact_number',
        'is_active',
        'last_login_at',
        'failed_login_attempts',
        'locked_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'locked_until' => 'datetime',
        ];
    }

    // Role helper methods (from HasRolePermissions trait)
    // isAdmin(), isParent(), isStaff(), hasClinicalAccess(), canAccessPatient()

    // Relationships
    public function parentLinks(): HasMany
    {
        return $this->hasMany(PatientParentLink::class, 'parent_user_id');
    }

    public function linkedPatients(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'patient_parent_links', 'parent_user_id', 'patient_id')
            ->withPivot('verification_status', 'verification_method', 'verified_at')
            ->withTimestamps();
    }

    // Alias for linkedPatients for better readability in parent context
    public function children(): BelongsToMany
    {
        return $this->linkedPatients();
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'parent_user_id');
    }

    public function createdMedicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class, 'created_by');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'created_by');
    }

    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }
}
