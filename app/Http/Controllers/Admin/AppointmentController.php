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

        return view('admin.appointments.create', compact('patients', 'parents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'parent_user_id' => ['nullable', 'exists:users,id'],
            'appointment_date' => ['required', 'date', 'after:now'],
            'reason' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
        ]);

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

        return view('admin.appointments.edit', compact('appointment', 'patients', 'parents'));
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
            'status' => ['required', 'in:pending,approved,completed,cancelled'],
            'reason' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
            'cancellation_reason' => ['nullable', 'required_if:status,cancelled', 'string', 'max:500'],
        ]);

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
            'status' => ['required', 'in:pending,approved,completed,cancelled'],
            'cancellation_reason' => ['nullable', 'required_if:status,cancelled', 'string', 'max:500'],
        ]);

        $appointment->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Appointment status updated successfully.');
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
}
