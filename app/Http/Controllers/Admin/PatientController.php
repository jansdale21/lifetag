<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Patient::query()->with(['nfcTag', 'parents']);

        // Search functionality - search by name, phone, email, or NFC tag UID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(first_name) LIKE ?', ['%'.strtolower($search).'%'])
                    ->orWhereRaw('LOWER(last_name) LIKE ?', ['%'.strtolower($search).'%'])
                    ->orWhereRaw('LOWER(contact_number) LIKE ?', ['%'.strtolower($search).'%'])
                    ->orWhereRaw('LOWER(email) LIKE ?', ['%'.strtolower($search).'%'])
                    ->orWhereHas('nfcTag', function ($q) use ($search) {
                        $q->whereRaw('LOWER(tag_uid) LIKE ?', ['%'.strtolower($search).'%']);
                    });
            });
        }

        // Filter by verification status
        if ($status = $request->input('status')) {
            $query->where('verification_status', $status);
        }

        // Filter by gender
        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }

        // Filter patients with/without NFC tags
        if ($request->filled('has_nfc')) {
            $hasNfc = $request->boolean('has_nfc');
            if ($hasNfc) {
                $query->has('nfcTag');
            } else {
                $query->doesntHave('nfcTag');
            }
        }

        // Sort
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $patients = $query->paginate(15)->withQueryString();

        return view('admin.patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        // Get all parent users for linking
        $availableParents = User::where('role', 'parent')
            ->where('is_active', true)
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return view('admin.patients.create', compact('availableParents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_type' => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'guardian_relationship' => ['nullable', 'in:mother,father,legal_guardian,grandparent,other'],
            'consent_given' => ['nullable', 'boolean'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'barangay' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'parent_email' => ['nullable', 'email', 'max:255'],
            'medical_notes' => ['nullable', 'string'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_contact_number' => ['nullable', 'string', 'max:20'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'father_contact_number' => ['nullable', 'string', 'max:20'],
            // Birth & Neonatal Information
            'birth_weight' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'birth_length' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'birth_head_circumference' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'gestational_age_weeks' => ['nullable', 'integer', 'min:20', 'max:45'],
            'delivery_type' => ['nullable', 'in:normal,cesarean,assisted'],
            'apgar_score_1min' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'apgar_score_5min' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'feeding_type_at_birth' => ['nullable', 'in:breastfed,formula,mixed'],
            'complications_at_birth' => ['nullable', 'string'],
            'newborn_screening_results' => ['nullable', 'string'],
            'birthplace_hospital' => ['nullable', 'string', 'max:255'],
            // Medical & Family History
            'allergies' => ['nullable', 'string'],
            'past_illnesses' => ['nullable', 'string'],
            'hospitalizations_surgeries' => ['nullable', 'string'],
            'chronic_conditions' => ['nullable', 'string'],
            'family_history' => ['nullable', 'string'],
            'current_medications' => ['nullable', 'string'],
            'parent_user_ids' => ['nullable', 'array'],
            'parent_user_ids.*' => ['exists:users,id'],
        ]);

        $patientData = array_filter($validated, fn ($value) => ! is_null($value) && $value !== '' && ! is_array($value));
        $patientData['verification_status'] = 'verified';
        $patientData['created_via_appointment'] = false;
        $patientData['nfc_optional'] = true;
        $patientData['country'] = $patientData['country'] ?? 'Philippines';

        // Handle consent
        if (isset($patientData['consent_given']) && $patientData['consent_given']) {
            $patientData['consent_date'] = now();
            $patientData['consent_method'] = 'digital';
        }

        $patient = Patient::create($patientData);

        // Link to parent accounts if provided (admin bypass verification)
        if (! empty($validated['parent_user_ids'])) {
            foreach ($validated['parent_user_ids'] as $parentId) {
                $patient->parentLinks()->create([
                    'parent_user_id' => $parentId,
                    'verification_status' => 'verified',
                    'verification_method' => 'admin_approval',
                    'verified_at' => now(),
                ]);
            }
        }

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Patient created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient): View
    {
        $patient->load([
            'nfcTag',
            'parents',
            'appointments' => fn ($q) => $q->latest()->limit(10),
            'medicalRecords' => fn ($q) => $q->latest()->limit(10),
            'parentLinks.parent',
            'visits' => fn ($q) => $q->with(['vitalSigns', 'growthRecords', 'vaccinations', 'prescriptions'])->latest('visit_date')->limit(10),
        ]);

        return view('admin.patients.show', compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient): View
    {
        $patient->load(['nfcTag', 'parents']);

        // Get all parent users for linking
        $availableParents = User::where('role', 'parent')
            ->where('is_active', true)
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();

        return view('admin.patients.edit', compact('patient', 'availableParents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_type' => ['nullable', 'in:A+,A-,B+,B-,AB+,AB-,O+,O-'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'guardian_relationship' => ['nullable', 'in:mother,father,legal_guardian,grandparent,other'],
            'consent_given' => ['nullable', 'boolean'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'barangay' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'parent_email' => ['nullable', 'email', 'max:255'],
            'medical_notes' => ['nullable', 'string'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_contact_number' => ['nullable', 'string', 'max:20'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'father_contact_number' => ['nullable', 'string', 'max:20'],
            // Birth & Neonatal Information
            'birth_weight' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'birth_length' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'birth_head_circumference' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'gestational_age_weeks' => ['nullable', 'integer', 'min:20', 'max:45'],
            'delivery_type' => ['nullable', 'in:normal,cesarean,assisted'],
            'apgar_score_1min' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'apgar_score_5min' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'feeding_type_at_birth' => ['nullable', 'in:breastfed,formula,mixed'],
            'complications_at_birth' => ['nullable', 'string'],
            'newborn_screening_results' => ['nullable', 'string'],
            'birthplace_hospital' => ['nullable', 'string', 'max:255'],
            // Medical & Family History
            'allergies' => ['nullable', 'string'],
            'past_illnesses' => ['nullable', 'string'],
            'hospitalizations_surgeries' => ['nullable', 'string'],
            'chronic_conditions' => ['nullable', 'string'],
            'family_history' => ['nullable', 'string'],
            'current_medications' => ['nullable', 'string'],
            'parent_user_ids' => ['nullable', 'array'],
            'parent_user_ids.*' => ['exists:users,id'],
        ]);

        $patientData = array_filter($validated, fn ($value) => ! is_null($value) && $value !== '' && ! is_array($value));

        // Handle consent
        if (isset($patientData['consent_given']) && $patientData['consent_given'] && ! $patient->consent_date) {
            $patientData['consent_date'] = now();
            $patientData['consent_method'] = 'digital';
        }

        $patient->update($patientData);

        // Sync parent links
        // Get current parent IDs (only non-soft-deleted)
        $currentParentIds = $patient->parentLinks()->pluck('parent_user_id')->toArray();
        $newParentIds = $validated['parent_user_ids'] ?? [];

        Log::info('Parent link sync', [
            'patient_id' => $patient->id,
            'current' => $currentParentIds,
            'submitted' => $newParentIds,
        ]);

        // Add new parents (restore if soft-deleted, create if new)
        $toAdd = array_diff($newParentIds, $currentParentIds);
        foreach ($toAdd as $parentId) {
            // Check if soft-deleted link exists
            $existingLink = $patient->parentLinks()->withTrashed()->where('parent_user_id', $parentId)->first();
            
            if ($existingLink && $existingLink->trashed()) {
                // Restore soft-deleted link
                $existingLink->restore();
            } elseif (!$existingLink) {
                // Create new link
                $patient->parentLinks()->create([
                    'parent_user_id' => $parentId,
                    'verification_status' => 'verified',
                    'verification_method' => 'admin_approval',
                    'verified_at' => now(),
                ]);
            }
        }

        // Remove unselected parents (soft delete)
        $toRemove = array_diff($currentParentIds, $newParentIds);
        if (!empty($toRemove)) {
            $patient->parentLinks()->whereIn('parent_user_id', $toRemove)->delete();
        }

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Patient updated successfully.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(Patient $patient): RedirectResponse
    {
        // Soft delete the patient
        $patient->delete();

        // Cascade soft delete to related records
        $patient->appointments()->delete();
        $patient->medicalRecords()->delete();

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'Patient moved to trash successfully.');
    }

    /**
     * Display trashed (soft deleted) patients.
     */
    public function trashed(Request $request): View
    {
        $this->authorize('viewAny', Patient::class);

        $query = Patient::onlyTrashed()->with(['nfcTag', 'parents']);

        // Search functionality for trashed patients
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $patients = $query->latest('deleted_at')->paginate(15);

        return view('admin.patients.trashed', compact('patients'));
    }

    /**
     * Restore a soft deleted patient.
     */
    public function restore(string $id): RedirectResponse
    {
        $patient = Patient::onlyTrashed()->findOrFail($id);

        $this->authorize('restore', $patient);

        // Restore the patient
        $patient->restore();

        // Restore related records
        $patient->appointments()->onlyTrashed()->restore();
        $patient->medicalRecords()->onlyTrashed()->restore();

        return redirect()
            ->route('admin.patients.trashed')
            ->with('success', 'Patient restored successfully.');
    }

    /**
     * Permanently delete a patient.
     */
    public function forceDelete(string $id): RedirectResponse
    {
        $patient = Patient::onlyTrashed()->findOrFail($id);

        $this->authorize('forceDelete', $patient);

        // Force delete related records first
        $patient->appointments()->onlyTrashed()->forceDelete();
        $patient->medicalRecords()->onlyTrashed()->forceDelete();
        $patient->parentLinks()->forceDelete();

        // Force delete NFC tag if exists
        if ($patient->nfcTag) {
            $patient->nfcTag->forceDelete();
        }

        // Finally, force delete the patient
        $patient->forceDelete();

        return redirect()
            ->route('admin.patients.trashed')
            ->with('success', 'Patient permanently deleted.');
    }

    /**
     * API: Search patients
     */
    public function apiSearch(Request $request)
    {
        $query = $request->input('q', '');

        $patients = Patient::query()
            ->where(function ($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhere('contact_number', 'like', "%{$query}%")
                    ->orWhereHas('nfcTag', function ($q) use ($query) {
                        $q->where('tag_uid', 'like', "%{$query}%");
                    });
            })
            ->with('nfcTag')
            ->limit(10)
            ->get(['id', 'first_name', 'last_name', 'date_of_birth', 'gender', 'contact_number']);

        return response()->json($patients);
    }

    /**
     * API: Get single patient
     */
    public function apiShow(Patient $patient)
    {
        $patient->load(['nfcTag', 'appointments' => function ($query) {
            $query->whereDate('appointment_date', today())->orderBy('appointment_time');
        }]);

        return response()->json($patient);
    }

    /**
     * API: Get patient appointments
     */
    public function apiAppointments(Request $request, Patient $patient)
    {
        $date = $request->input('date', today()->toDateString());

        $appointments = $patient->appointments()
            ->whereDate('appointment_date', $date)
            ->orderBy('appointment_time')
            ->get();

        return response()->json($appointments);
    }
}
