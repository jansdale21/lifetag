<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGrowthRecordRequest;
use App\Models\GrowthRecord;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GrowthRecordController extends Controller
{
    public function index(Patient $patient): View
    {
        $growthRecords = $patient->growthRecords()
            ->with('recordedBy')
            ->orderBy('measurement_date', 'desc')
            ->paginate(20);

        return view('admin.patients.growth.index', compact('patient', 'growthRecords'));
    }

    public function charts(Patient $patient): View
    {
        return view('admin.patients.growth.charts', compact('patient'));
    }

    public function create(Patient $patient): View
    {
        return view('admin.patients.growth.create', compact('patient'));
    }

    public function store(StoreGrowthRecordRequest $request, Patient $patient): RedirectResponse
    {
        $data = $request->validated();
        $data['patient_id'] = $patient->id;
        $data['recorded_by'] = \Illuminate\Support\Facades\Auth::id();

        // Auto-calculate BMI if weight and height are provided
        if (isset($data['weight']) && isset($data['height'])) {
            $heightInMeters = $data['height'] / 100;
            $data['bmi'] = round($data['weight'] / ($heightInMeters * $heightInMeters), 2);
        }

        GrowthRecord::create($data);

        return redirect()
            ->route('admin.patients.growth.index', $patient)
            ->with('success', 'Growth record added successfully.');
    }

    public function edit(Patient $patient, GrowthRecord $growthRecord): View
    {
        return view('admin.patients.growth.edit', compact('patient', 'growthRecord'));
    }

    public function update(StoreGrowthRecordRequest $request, Patient $patient, GrowthRecord $growthRecord): RedirectResponse
    {
        $data = $request->validated();

        // Auto-calculate BMI if weight and height are provided
        if (isset($data['weight']) && isset($data['height'])) {
            $heightInMeters = $data['height'] / 100;
            $data['bmi'] = round($data['weight'] / ($heightInMeters * $heightInMeters), 2);
        }

        $growthRecord->update($data);

        return redirect()
            ->route('admin.patients.growth.index', $patient)
            ->with('success', 'Growth record updated successfully.');
    }

    public function destroy(Patient $patient, GrowthRecord $growthRecord): RedirectResponse
    {
        $growthRecord->delete();

        return redirect()
            ->route('admin.patients.growth.index', $patient)
            ->with('success', 'Growth record deleted successfully.');
    }

    public function chart(Patient $patient): View
    {
        $growthRecords = $patient->growthRecords()
            ->orderBy('measurement_date', 'asc')
            ->get();

        return view('admin.patients.growth.chart', compact('patient', 'growthRecords'));
    }
}
