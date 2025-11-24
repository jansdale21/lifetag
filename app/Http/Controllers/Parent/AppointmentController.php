<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\PatientParentLink;
use App\Models\UnavailableDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments for the parent's children.
     */
    public function index()
    {
        $user = Auth::user();

        // Get all appointments for patients linked to this parent
        $appointments = Appointment::whereHas('patient.parentLinks', function ($query) use ($user) {
            $query->where('parent_user_id', $user->id)
                ->where('verification_status', 'verified');
        })
            ->with(['patient'])
            ->latest('appointment_date')
            ->paginate(15);

        return view('parent.appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new appointment.
     */
    public function create()
    {
        $user = Auth::user();

        // Get all verified linked children
        $patients = Patient::whereHas('parentLinks', function ($query) use ($user) {
            $query->where('parent_user_id', $user->id)
                ->where('verification_status', 'verified');
        })->get();

        if ($patients->isEmpty()) {
            return redirect()->route('parent.dashboard')
                ->with('error', 'You need to have verified children linked to your account before booking appointments.');
        }

        return view('parent.appointments.create', compact('patients'));
    }

    /**
     * Store a newly created appointment in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_slot_id' => 'required|exists:appointment_slots,id',
            'reason' => 'required|string|max:500',
        ]);

        // Verify parent has access to this patient
        $link = PatientParentLink::where('patient_id', $validated['patient_id'])
            ->where('parent_user_id', $user->id)
            ->where('verification_status', 'verified')
            ->firstOrFail();

        // Check if the date is unavailable
        $unavailableDate = UnavailableDate::where('unavailable_date', $validated['appointment_date'])
            ->where('type', 'full_day')
            ->first();

        if ($unavailableDate) {
            return back()->withInput()->withErrors([
                'appointment_date' => 'This date is unavailable. Reason: '.$unavailableDate->reason,
            ]);
        }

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

        // Create appointment with pending status
        $appointment = Appointment::create([
            'patient_id' => $validated['patient_id'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_slot_id' => $validated['appointment_slot_id'],
            'reason' => $validated['reason'],
            'status' => 'pending',
            'requested_by' => $user->id,
        ]);

        return redirect()->route('parent.appointments.index')
            ->with('success', 'Appointment request submitted successfully. Waiting for admin approval.');
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        $user = Auth::user();

        // Verify parent has access to this appointment
        $link = PatientParentLink::where('patient_id', $appointment->patient_id)
            ->where('parent_user_id', $user->id)
            ->where('verification_status', 'verified')
            ->firstOrFail();

        $appointment->load(['patient']);

        return view('parent.appointments.show', compact('appointment'));
    }

    /**
     * Cancel an appointment
     */
    public function cancel(Request $request, Appointment $appointment)
    {
        $user = Auth::user();

        // Verify parent has access to this appointment
        $link = PatientParentLink::where('patient_id', $appointment->patient_id)
            ->where('parent_user_id', $user->id)
            ->where('verification_status', 'verified')
            ->firstOrFail();

        // Check if appointment can be cancelled
        if (in_array($appointment->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'This appointment cannot be cancelled.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        // Update appointment status
        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $validated['cancellation_reason'],
            'cancelled_by' => $user->id,
            'cancelled_at' => now(),
        ]);

        return redirect()->route('parent.appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * Get unavailable dates for appointment scheduling
     */
    public function getUnavailableDates()
    {
        $unavailableDates = UnavailableDate::where('unavailable_date', '>=', now()->toDateString())
            ->orderBy('unavailable_date')
            ->get()
            ->map(function ($date) {
                return [
                    'date' => $date->unavailable_date,
                    'type' => $date->type,
                    'start_time' => $date->start_time,
                    'end_time' => $date->end_time,
                    'reason' => $date->reason,
                ];
            });

        return response()->json($unavailableDates);
    }
}
