<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\Patient;
use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Http\Request;

class VaccinationController extends Controller
{
    /**
     * Display a listing of vaccinations for a patient.
     */
    public function index(Patient $patient)
    {
        $vaccinations = $patient->vaccinations()
            ->with('administrator')
            ->orderBy('administered_date', 'desc')
            ->paginate(15);

        return view('admin.patients.vaccinations.index', compact('patient', 'vaccinations'));
    }

    /**
     * Show the form for creating a new vaccination.
     */
    public function create(Patient $patient)
    {
        $administrators = User::where('role', 'admin')->get();

        // Common pediatric vaccines
        $commonVaccines = [
            'BCG (Bacillus Calmette-Guérin)' => ['doses' => 1, 'site' => 'left_arm'],
            'Hepatitis B' => ['doses' => 3, 'site' => 'right_thigh'],
            'DTaP (Diphtheria, Tetanus, Pertussis)' => ['doses' => 5, 'site' => 'left_thigh'],
            'Hib (Haemophilus influenzae type b)' => ['doses' => 4, 'site' => 'right_thigh'],
            'Polio (IPV)' => ['doses' => 4, 'site' => 'left_thigh'],
            'Pneumococcal (PCV)' => ['doses' => 4, 'site' => 'right_thigh'],
            'Rotavirus' => ['doses' => 3, 'site' => 'oral'],
            'MMR (Measles, Mumps, Rubella)' => ['doses' => 2, 'site' => 'left_arm'],
            'Varicella (Chickenpox)' => ['doses' => 2, 'site' => 'right_arm'],
            'Hepatitis A' => ['doses' => 2, 'site' => 'left_arm'],
            'Influenza (Flu)' => ['doses' => 1, 'site' => 'left_arm'],
            'COVID-19' => ['doses' => 2, 'site' => 'left_arm'],
            'HPV (Human Papillomavirus)' => ['doses' => 2, 'site' => 'left_arm'],
            'Meningococcal' => ['doses' => 2, 'site' => 'left_arm'],
        ];

        return view('admin.patients.vaccinations.create', compact('patient', 'administrators', 'commonVaccines'));
    }

    /**
     * Store a newly created vaccination.
     */
    public function store(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'vaccine_name' => 'required|string|max:255',
            'vaccine_manufacturer' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'dose_number' => 'required|integer|min:1',
            'total_doses_required' => 'required|integer|min:1',
            'administered_date' => 'required|date',
            'next_due_date' => 'nullable|date|after:administered_date',
            'administration_site' => 'nullable|string|max:255',
            'administered_by' => 'required|exists:users,id',
            'adverse_reactions' => 'nullable|string',
            'notes' => 'nullable|string',
            'inventory_item_id' => 'nullable|exists:inventory_items,id',
        ]);

        $validated['patient_id'] = $patient->id;

        $vaccination = Vaccination::create($validated);

        // Auto-deduct from inventory if linked to inventory item (1 dose per vaccination)
        if ($vaccination->inventory_item_id) {
            $inventoryItem = InventoryItem::find($vaccination->inventory_item_id);
            if ($inventoryItem && $inventoryItem->quantity_in_stock >= 1) {
                $inventoryItem->removeStock(
                    1,
                    \Illuminate\Support\Facades\Auth::user(),
                    "Administered via vaccination #{$vaccination->id} for {$patient->first_name} {$patient->last_name}",
                    [
                        'reference_type' => Vaccination::class,
                        'reference_id' => $vaccination->id,
                    ]
                );
            }
        }

        return redirect()
            ->route('admin.patients.vaccinations.index', $patient)
            ->with('success', 'Vaccination record created successfully.');
    }

    /**
     * Show the form for editing a vaccination.
     */
    public function edit(Patient $patient, Vaccination $vaccination)
    {
        $administrators = User::where('role', 'admin')->get();

        return view('admin.patients.vaccinations.edit', compact('patient', 'vaccination', 'administrators'));
    }

    /**
     * Update a vaccination record.
     */
    public function update(Request $request, Patient $patient, Vaccination $vaccination)
    {
        $validated = $request->validate([
            'vaccine_name' => 'required|string|max:255',
            'vaccine_manufacturer' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'dose_number' => 'required|integer|min:1',
            'total_doses_required' => 'required|integer|min:1',
            'administered_date' => 'required|date',
            'next_due_date' => 'nullable|date|after:administered_date',
            'administration_site' => 'nullable|string|max:255',
            'administered_by' => 'required|exists:users,id',
            'adverse_reactions' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $vaccination->update($validated);

        return redirect()
            ->route('admin.patients.vaccinations.index', $patient)
            ->with('success', 'Vaccination record updated successfully.');
    }

    /**
     * Remove a vaccination record.
     */
    public function destroy(Patient $patient, Vaccination $vaccination)
    {
        $vaccination->delete();

        return redirect()
            ->route('admin.patients.vaccinations.index', $patient)
            ->with('success', 'Vaccination record deleted successfully.');
    }
}
