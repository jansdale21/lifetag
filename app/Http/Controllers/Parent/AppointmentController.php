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
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'required|string|max:500',
        ]);

        // Verify parent has access to this patient
        $link = PatientParentLink::where('patient_id', $validated['patient_id'])
            ->where('parent_user_id', $user->id)
            ->where('verification_status', 'verified')
            ->firstOrFail();

        // Check if the date/time is unavailable
        $unavailableDate = UnavailableDate::where('unavailable_date', $validated['appointment_date'])->first();

        if ($unavailableDate) {
            if ($unavailableDate->type === 'full_day') {
                return back()->withInput()->withErrors([
                    'appointment_date' => 'This date is unavailable. Reason: '.$unavailableDate->reason,
                ]);
            }

            if ($unavailableDate->type === 'time_slot') {
                $appointmentTime = $validated['appointment_time'];
                if ($appointmentTime >= $unavailableDate->start_time && $appointmentTime <= $unavailableDate->end_time) {
                    return back()->withInput()->withErrors([
                        'appointment_time' => 'This time slot is unavailable ('.$unavailableDate->start_time.' - '.$unavailableDate->end_time.'). Reason: '.$unavailableDate->reason,
                    ]);
                }
            }
        }

        // Create appointment with pending status
        $appointment = Appointment::create([
            'patient_id' => $validated['patient_id'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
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
