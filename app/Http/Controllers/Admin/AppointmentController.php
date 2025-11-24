<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Appointment::query()->with(['patient', 'parent']);

        // Search functionality
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by date range
        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('appointment_date', '>=', $dateFrom);
        }
        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('appointment_date', '<=', $dateTo);
        }

        // Filter by patient
        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        // Sort
        $sortBy = $request->input('sort_by', 'appointment_date');
        $sortOrder = $request->input('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $appointments = $query->paginate(15)->withQueryString();

        return view('admin.appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $patients = Patient::orderBy('first_name')->orderBy('last_name')->get();
        $parents = User::where('role', 'parent')->where('is_active', true)->orderBy('name')->get();
        $slots = \App\Models\AppointmentSlot::where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.appointments.create', compact('patients', 'parents', 'slots'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'parent_user_id' => ['nullable', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_slot_id' => ['required', 'exists:appointment_slots,id'],
            'reason' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
        ]);

        // Check slot capacity
        $slot = \App\Models\AppointmentSlot::findOrFail($validated['appointment_slot_id']);

        if (! $slot->is_active) {
            return back()->withInput()->withErrors([
                'appointment_slot_id' => 'This time slot is currently disabled.',
            ]);
        }

        // If appointment is for today, check if slot time has passed
        if (\Carbon\Carbon::parse($validated['appointment_date'])->isToday()) {
            $slotEndTime = \Carbon\Carbon::parse($slot->end_time);
            if (now()->isAfter($slotEndTime)) {
                return back()->withInput()->withErrors([
                    'appointment_slot_id' => 'This time slot has already passed for today. Please select a different time or date.',
                ]);
            }
        }

        if (! $slot->hasAvailability($validated['appointment_date'])) {
            return back()->withInput()->withErrors([
                'appointment_slot_id' => 'This time slot is fully booked. Please select a different time.',
            ]);
        }

        $validated['status'] = 'pending';

        $appointment = Appointment::create($validated);

        return redirect()
            ->route('admin.appointments.show', $appointment)
            ->with('success', 'Appointment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment): View
    {
        $appointment->load(['patient', 'parent', 'medicalRecords']);

        return view('admin.appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment): View
    {
        $patients = Patient::orderBy('first_name')->orderBy('last_name')->get();
        $parents = User::where('role', 'parent')->where('is_active', true)->orderBy('name')->get();
        $slots = \App\Models\AppointmentSlot::where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.appointments.edit', compact('appointment', 'patients', 'parents', 'slots'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'parent_user_id' => ['nullable', 'exists:users,id'],
            'appointment_date' => ['required', 'date'],
            'appointment_slot_id' => ['required', 'exists:appointment_slots,id'],
            'status' => ['required', 'in:pending,confirmed,checked_in,in_consultation,completed,cancelled'],
            'reason' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
            'cancellation_reason' => ['nullable', 'required_if:status,cancelled', 'string', 'max:500'],
        ]);

        // Check slot capacity if changing date or slot
        if ($appointment->appointment_date != $validated['appointment_date'] ||
            $appointment->appointment_slot_id != $validated['appointment_slot_id']) {

            $slot = \App\Models\AppointmentSlot::findOrFail($validated['appointment_slot_id']);

            if (! $slot->is_active) {
                return back()->withInput()->withErrors([
                    'appointment_slot_id' => 'This time slot is currently disabled.',
                ]);
            }

            // Check availability excluding current appointment
            $bookedCount = \App\Models\Appointment::where('appointment_date', $validated['appointment_date'])
                ->where('appointment_slot_id', $validated['appointment_slot_id'])
                ->where('id', '!=', $appointment->id)
                ->whereIn('status', ['pending', 'confirmed', 'checked_in', 'in_consultation'])
                ->count();

            if ($bookedCount >= $slot->max_capacity) {
                return back()->withInput()->withErrors([
                    'appointment_slot_id' => 'This time slot is fully booked. Please select a different time.',
                ]);
            }
        }

        $appointment->update($validated);

        return redirect()
            ->route('admin.appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    /**
     * Update appointment status.
     */
    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,checked_in,in_consultation,completed,cancelled'],
            'cancellation_reason' => ['nullable', 'required_if:status,cancelled', 'string', 'max:500'],
        ]);

        $appointment->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Appointment status updated successfully.');
    }

    /**
     * Approve a pending appointment.
     */
    public function approve(Appointment $appointment): RedirectResponse
    {
        if ($appointment->status !== 'pending') {
            return redirect()
                ->back()
                ->with('error', 'Only pending appointments can be approved.');
        }

        $appointment->update(['status' => 'confirmed']);

        return redirect()
            ->back()
            ->with('success', 'Appointment has been approved successfully.');
    }

    /**
     * Display trashed appointments.
     */
    public function trashed(Request $request): View
    {
        $query = Appointment::onlyTrashed()->with(['patient', 'parent']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        $appointments = $query->latest('deleted_at')->paginate(15);

        return view('admin.appointments.trashed', compact('appointments'));
    }

    /**
     * Restore a soft deleted appointment.
     */
    public function restore(string $id): RedirectResponse
    {
        $appointment = Appointment::onlyTrashed()->findOrFail($id);
        $appointment->restore();

        return redirect()
            ->route('admin.appointments.trashed')
            ->with('success', 'Appointment restored successfully.');
    }

    /**
     * Permanently delete an appointment.
     */
    public function forceDelete(string $id): RedirectResponse
    {
        $appointment = Appointment::onlyTrashed()->findOrFail($id);
        $appointment->forceDelete();

        return redirect()
            ->route('admin.appointments.trashed')
            ->with('success', 'Appointment permanently deleted.');
    }

    /**
     * Cancel an appointment with reason.
     */
    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:1000'],
        ]);

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
            'cancelled_by' => $request->user()->id,
            'cancelled_at' => now(),
        ]);

        return back()->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * Bulk cancel appointments (for when doctor unavailable).
     */
    public function bulkCancel(Request $request): RedirectResponse
    {
        $request->validate([
            'appointment_ids' => ['required', 'array'],
            'appointment_ids.*' => ['exists:appointments,id'],
            'cancellation_reason' => ['required', 'string', 'max:1000'],
        ]);

        Appointment::whereIn('id', $request->appointment_ids)
            ->where('status', '!=', 'cancelled')
            ->update([
                'status' => 'cancelled',
                'cancellation_reason' => $request->cancellation_reason,
                'cancelled_by' => $request->user()->id,
                'cancelled_at' => now(),
            ]);

        $count = count($request->appointment_ids);

        return back()->with('success', "{$count} appointment(s) cancelled successfully.");
    }

    /**
     * Get appointments count for AJAX polling
     */
    public function count(Request $request)
    {
        $query = Appointment::query();

        // Apply same filters as index
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($dateFrom = $request->input('date_from')) {
            $query->whereDate('appointment_date', '>=', $dateFrom);
        }

        if ($dateTo = $request->input('date_to')) {
            $query->whereDate('appointment_date', '<=', $dateTo);
        }

        if ($patientId = $request->input('patient_id')) {
            $query->where('patient_id', $patientId);
        }

        return response()->json([
            'total' => $query->count(),
            'by_status' => [
                'pending' => Appointment::where('status', 'pending')->count(),
                'confirmed' => Appointment::where('status', 'confirmed')->count(),
                'completed' => Appointment::where('status', 'completed')->count(),
                'cancelled' => Appointment::where('status', 'cancelled')->count(),
            ],
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
