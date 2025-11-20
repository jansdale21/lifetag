<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view appointments (filtered by patient access)
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Appointment $appointment): bool
    {
        // Admin and staff can view all appointments
        if (in_array($user->role, ['admin', 'staff'])) {
            return true;
        }

        // Parents can view appointments for their children
        if ($user->role === 'parent') {
            return $appointment->patient->patientParentLinks()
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
        // All users can create appointments
        // Admin/staff can create for any patient
        // Parents can create for their children
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Appointment $appointment): bool
    {
        // Admin and staff can update all appointments
        if (in_array($user->role, ['admin', 'staff'])) {
            return true;
        }

        // Parents can only update appointments for their children
        // And only if status is still 'pending'
        if ($user->role === 'parent') {
            $isTheirChild = $appointment->patient->patientParentLinks()
                ->where('parent_user_id', $user->id)
                ->exists();

            return $isTheirChild && $appointment->status === 'pending';
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Appointment $appointment): bool
    {
        // Admin and staff can cancel any appointment
        if (in_array($user->role, ['admin', 'staff'])) {
            return true;
        }

        // Parents can cancel their children's pending appointments
        if ($user->role === 'parent') {
            $isTheirChild = $appointment->patient->patientParentLinks()
                ->where('parent_user_id', $user->id)
                ->exists();

            return $isTheirChild && $appointment->status === 'pending';
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Appointment $appointment): bool
    {
        // Only admin can restore appointments
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Appointment $appointment): bool
    {
        // Only admin can permanently delete
        return $user->role === 'admin';
    }
}
