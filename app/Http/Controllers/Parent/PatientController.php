<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\PatientParentLink;
use Illuminate\Support\Facades\Auth;

class PatientController extends Controller
{
    /**
     * Display a listing of the parent's linked children.
     */
    public function index()
    {
        $user = Auth::user();

        // Get all patients linked to this parent (only verified links)
        $patients = Patient::whereHas('parentLinks', function ($query) use ($user) {
            $query->where('parent_user_id', $user->id)
                ->where('verification_status', 'verified');
        })
            ->with(['nfcTag', 'appointments' => function ($query) {
                $query->latest()->limit(3);
            }])
            ->get();

        return view('parent.patients.index', compact('patients'));
    }

    /**
     * Display the specified patient's details and medical records.
     */
    public function show(Patient $patient)
    {
        $user = Auth::user();

        // Verify this parent has access to this patient
        $link = PatientParentLink::where('patient_id', $patient->id)
            ->where('parent_user_id', $user->id)
            ->where('verification_status', 'verified')
            ->firstOrFail();

        // Load all related data
        $patient->load([
            'nfcTag',
            'appointments' => function ($query) {
                $query->latest();
            },
            'medicalRecords' => function ($query) {
                $query->latest();
            },
            'vaccinations' => function ($query) {
                $query->orderBy('administered_date', 'desc');
            },
        ]);

        return view('parent.patients.show', compact('patient'));
    }
}
