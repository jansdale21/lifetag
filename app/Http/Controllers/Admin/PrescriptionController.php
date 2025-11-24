<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function index(Patient $patient): View
    {
        $prescriptions = $patient->prescriptions()
            ->with('creator')
            ->orderBy('prescribed_date', 'desc')
            ->paginate(20);

        return view('admin.patients.prescriptions.index', compact('patient', 'prescriptions'));
    }

    public function create(Patient $patient): View
    {
        $templates = PrescriptionTemplate::active()->orderBy('category')->orderBy('name')->get();

        return view('admin.patients.prescriptions.create', compact('patient', 'templates'));
    }

    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $validated = $request->validate([
            'medication_name' => ['required', 'string', 'max:255'],
            'dosage' => ['required', 'string', 'max:100'],
            'frequency' => ['required', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'instructions' => ['nullable', 'string'],
            'prescribed_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'inventory_item_id' => ['nullable', 'exists:inventory_items,id'],
        ]);

        $validated['patient_id'] = $patient->id;
        $validated['created_by'] = \Illuminate\Support\Facades\Auth::id();
        $validated['prescribed_by'] = \Illuminate\Support\Facades\Auth::user()->name;

        $prescription = Prescription::create($validated);

        // Auto-deduct from inventory if linked to inventory item
        if ($prescription->inventory_item_id && $prescription->quantity) {
            $inventoryItem = InventoryItem::find($prescription->inventory_item_id);
            if ($inventoryItem && $inventoryItem->quantity_in_stock >= $prescription->quantity) {
                $inventoryItem->removeStock(
                    $prescription->quantity,
                    \Illuminate\Support\Facades\Auth::user(),
                    "Dispensed via prescription #{$prescription->id} for {$patient->first_name} {$patient->last_name}",
                    [
                        'reference_type' => Prescription::class,
                        'reference_id' => $prescription->id,
                    ]
                );
            }
        }

        return redirect()
            ->route('admin.patients.prescriptions.index', $patient)
            ->with('success', 'Prescription created successfully.');
    }

    public function show(Patient $patient, Prescription $prescription): View
    {
        return view('admin.patients.prescriptions.show', compact('patient', 'prescription'));
    }

    public function edit(Patient $patient, Prescription $prescription): View
    {
        $templates = PrescriptionTemplate::active()->orderBy('category')->orderBy('name')->get();

        return view('admin.patients.prescriptions.edit', compact('patient', 'prescription', 'templates'));
    }

    public function update(Request $request, Patient $patient, Prescription $prescription): RedirectResponse
    {
        $validated = $request->validate([
            'medication_name' => ['required', 'string', 'max:255'],
            'dosage' => ['required', 'string', 'max:100'],
            'frequency' => ['required', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:100'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'instructions' => ['nullable', 'string'],
            'prescribed_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $prescription->update($validated);

        return redirect()
            ->route('admin.patients.prescriptions.index', $patient)
            ->with('success', 'Prescription updated successfully.');
    }

    public function destroy(Patient $patient, Prescription $prescription): RedirectResponse
    {
        $prescription->delete();

        return redirect()
            ->route('admin.patients.prescriptions.index', $patient)
            ->with('success', 'Prescription deleted successfully.');
    }

    public function loadTemplate(Patient $patient, PrescriptionTemplate $template)
    {
        return response()->json($template);
    }

    public function print(Prescription $prescription): View
    {
        $prescription->load(['patient', 'prescriber', 'visit']);

        return view('admin.prescriptions.print', compact('prescription'));
    }

    public function email(Prescription $prescription)
    {
        $prescription->load(['patient', 'prescriber', 'visit']);

        // Get parent emails
        $parentEmails = $prescription->patient->parents()
            ->where('verification_status', 'verified')
            ->pluck('email')
            ->filter()
            ->toArray();

        if (empty($parentEmails)) {
            return response()->json([
                'success' => false,
                'message' => 'No verified parent email addresses found for this patient.',
            ], 400);
        }

        try {
            foreach ($parentEmails as $email) {
                \Mail::to($email)->send(new \App\Mail\PrescriptionEmail($prescription));
            }

            return response()->json([
                'success' => true,
                'message' => 'Prescription sent successfully to '.count($parentEmails).' parent(s).',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: '.$e->getMessage(),
            ], 500);
        }
    }
}
