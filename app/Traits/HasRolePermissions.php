<?php

namespace App\Traits;

trait HasRolePermissions
{
    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is staff.
     */
    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    /**
     * Check if user is parent.
     */
    public function isParent(): bool
    {
        return $this->role === 'parent';
    }

    /**
     * Check if user is admin or staff (has clinical access).
     */
    public function hasClinicalAccess(): bool
    {
        return in_array($this->role, ['admin', 'staff']);
    }

    /**
     * Check if user can access a specific patient's data.
     */
    public function canAccessPatient(int $patientId): bool
    {
        // Admin and staff can access all patients
        if ($this->hasClinicalAccess()) {
            return true;
        }

        // Parents can only access their linked children
        if ($this->isParent()) {
            return $this->parentLinks()->where('patient_id', $patientId)->exists();
        }

        return false;
    }

    /**
     * Get IDs of patients this user can access.
     */
    public function getAccessiblePatientIds(): array
    {
        // Admin and staff can access all patients
        if ($this->hasClinicalAccess()) {
            return \App\Models\Patient::pluck('id')->toArray();
        }

        // Parents can only access their linked children
        if ($this->isParent()) {
            return $this->parentLinks()->pluck('patient_id')->toArray();
        }

        return [];
    }
}
