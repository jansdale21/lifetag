<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVitalSignRequest;
use App\Models\Patient;
use App\Models\VitalSign;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VitalSignController extends Controller
{
    public function index(Patient $patient): View
    {
        $vitalSigns = $patient->vitalSigns()
            ->with('recordedBy')
            ->orderBy('measurement_datetime', 'desc')
            ->paginate(20);

        return view('admin.patients.vitals.index', compact('patient', 'vitalSigns'));
    }

    public function create(Patient $patient): View
    {
        $visits = $patient->visits()->latest()->limit(10)->get();

        return view('admin.patients.vitals.create', compact('patient', 'visits'));
    }

    public function store(StoreVitalSignRequest $request, Patient $patient): RedirectResponse
    {
        $data = $request->validated();
        $data['patient_id'] = $patient->id;
        $data['recorded_by'] = \Illuminate\Support\Facades\Auth::id();

        // Combine date and time if provided separately
        if (isset($data['measurement_date']) && isset($data['measurement_time'])) {
            $data['measurement_datetime'] = $data['measurement_date'].' '.$data['measurement_time'];
            unset($data['measurement_date'], $data['measurement_time']);
        }

        VitalSign::create($data);

        return redirect()
            ->route('admin.patients.vitals.index', $patient)
            ->with('success', 'Vital signs recorded successfully.');
    }

    public function edit(Patient $patient, VitalSign $vitalSign): View
    {
        return view('admin.patients.vitals.edit', compact('patient', 'vitalSign'));
    }

    public function update(StoreVitalSignRequest $request, Patient $patient, VitalSign $vitalSign): RedirectResponse
    {
        $vitalSign->update($request->validated());

        return redirect()
            ->route('admin.patients.vitals.index', $patient)
            ->with('success', 'Vital signs updated successfully.');
    }

    public function destroy(Patient $patient, VitalSign $vitalSign): RedirectResponse
    {
        $vitalSign->delete();

        return redirect()
            ->route('admin.patients.vitals.index', $patient)
            ->with('success', 'Vital signs deleted successfully.');
    }
}
