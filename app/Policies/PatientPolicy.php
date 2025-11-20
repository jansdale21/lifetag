<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Admin and staff can view all patients
        // Parents can view patients (filtered by scope in controller)
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Patient $patient): bool
    {
        // Admin and staff can view any patient
        if (in_array($user->role, ['admin', 'staff'])) {
            return true;
        }

        // Parents can only view their own children
        if ($user->role === 'parent') {
            return $patient->patientParentLinks()
                ->where('parent_user_id', $user->id)
                ->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only admin and staff can create patients
        return in_array($user->role, ['admin', 'staff']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Patient $patient): bool
    {
        // Admin and staff can update any patient
        if (in_array($user->role, ['admin', 'staff'])) {
            return true;
        }

        // Parents can update their own children's non-medical info
        if ($user->role === 'parent') {
            return $patient->patientParentLinks()
                ->where('parent_user_id', $user->id)
                ->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Patient $patient): bool
    {
        // Only admin can delete patients (soft delete)
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Patient $patient): bool
    {
        // Only admin can restore deleted patients
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Patient $patient): bool
    {
        // Only admin can permanently delete
        return $user->role === 'admin';
    }
}
