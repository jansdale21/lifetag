<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\ChiefComplaint;
use App\Models\DiagnosisCode;
use App\Models\GrowthRecord;
use App\Models\InventoryItem;
use App\Models\Notification;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Models\Vaccination;
use App\Models\Visit;
use App\Models\VitalSign;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Patient $patient): View
    {
        $visits = $patient->visits()
            ->with(['vitalSigns', 'growthRecords'])
            ->latest('visit_date')
            ->paginate(20);

        return view('admin.patients.visits.index', compact('patient', 'visits'));
    }

    public function create(Patient $patient): View
    {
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

        $administrators = User::where('role', 'admin')->get();
        $vaccineInventory = InventoryItem::where('type', 'vaccine')
            ->where('is_active', true)
            ->where('quantity_in_stock', '>', 0)
            ->orderBy('name')
            ->get();
        $medicineInventory = InventoryItem::whereIn('type', ['medicine', 'vitamin'])
            ->where('is_active', true)
            ->where('quantity_in_stock', '>', 0)
            ->orderBy('name')
            ->get();

        // Get common complaints and diagnosis codes
        $chiefComplaints = ChiefComplaint::common()->get();
        $diagnosisCodes = DiagnosisCode::common()->get();

        return view('admin.visits.create', compact('patient', 'commonVaccines', 'administrators', 'vaccineInventory', 'medicineInventory', 'chiefComplaints', 'diagnosisCodes'));
    }

    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $validated = $request->validate([
            // Visit basics
            'visit_date' => ['required', 'date', 'before_or_equal:today'],
            'visit_type' => ['required', 'in:checkup,sick_visit,vaccination,follow_up,consultation'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'reason' => ['nullable', 'string'],

            // Vitals
            'temperature' => ['nullable', 'numeric', 'between:30,45'],
            'pulse_rate' => ['nullable', 'integer', 'between:30,250'],
            'respiratory_rate' => ['nullable', 'integer', 'between:5,100'],
            'blood_pressure' => ['nullable', 'string', 'max:20'],
            'oxygen_saturation' => ['nullable', 'integer', 'between:50,100'],

            // Growth
            'weight' => ['nullable', 'numeric', 'between:0.1,200'],
            'height' => ['nullable', 'numeric', 'between:1,250'],
            'head_circumference' => ['nullable', 'numeric', 'between:10,100'],

            // Examination & Diagnosis
            'physical_exam' => ['nullable', 'string'],
            'diagnosis' => ['nullable', 'string'],
            'diagnosis_code_id' => ['nullable', 'exists:diagnosis_codes,id'],
            'diagnosis_code_ids' => ['nullable', 'array'],
            'diagnosis_code_ids.*' => ['exists:diagnosis_codes,id'],
            'chief_complaint_id' => ['nullable', 'exists:chief_complaints,id'],
            'chief_complaint_ids' => ['nullable', 'array'],
            'chief_complaint_ids.*' => ['exists:chief_complaints,id'],

            // Treatment
            'treatment_plan' => ['nullable', 'string'],
            'follow_up_notes' => ['nullable', 'string'],

            // Additional notes
            'parent_concerns' => ['nullable', 'string'],
            'developmental_notes' => ['nullable', 'string'],

            // Vaccinations (array of vaccines administered during visit)
            'vaccinations' => ['nullable', 'array'],
            'vaccinations.*.vaccine_name' => ['required_with:vaccinations', 'string'],
            'vaccinations.*.vaccine_manufacturer' => ['nullable', 'string'],
            'vaccinations.*.batch_number' => ['nullable', 'string'],
            'vaccinations.*.dose_number' => ['required_with:vaccinations', 'integer', 'min:1'],
            'vaccinations.*.total_doses_required' => ['required_with:vaccinations', 'integer', 'min:1'],
            'vaccinations.*.administration_site' => ['nullable', 'string'],
            'vaccinations.*.administered_by' => ['required_with:vaccinations', 'exists:users,id'],
            'vaccinations.*.adverse_reactions' => ['nullable', 'string'],
            'vaccinations.*.notes' => ['nullable', 'string'],
            'vaccinations.*.inventory_item_id' => ['nullable', 'exists:inventory_items,id'],

            // Prescriptions (array of medications prescribed during visit)
            'prescriptions' => ['nullable', 'array'],
            'prescriptions.*.medication_name' => ['required_with:prescriptions', 'string'],
            'prescriptions.*.generic_name' => ['nullable', 'string'],
            'prescriptions.*.form' => ['required_with:prescriptions', 'string'],
            'prescriptions.*.strength' => ['required_with:prescriptions', 'string'],
            'prescriptions.*.route' => ['nullable', 'string'],
            'prescriptions.*.dosage' => ['required_with:prescriptions', 'string'],
            'prescriptions.*.frequency' => ['required_with:prescriptions', 'string'],
            'prescriptions.*.duration_days' => ['nullable', 'integer', 'min:1'],
            'prescriptions.*.timing' => ['nullable', 'string'],
            'prescriptions.*.quantity' => ['required_with:prescriptions', 'integer', 'min:1'],
            'prescriptions.*.unit' => ['nullable', 'string'],
            'prescriptions.*.instructions' => ['nullable', 'string'],
            'prescriptions.*.inventory_item_id' => ['nullable', 'exists:inventory_items,id'],

            // Follow-up appointment
            'schedule_followup' => ['nullable', 'boolean'],
            'followup_date' => ['nullable', 'required_if:schedule_followup,true', 'date', 'after:visit_date'],
            'followup_time' => ['nullable', 'required_if:schedule_followup,true', 'date_format:H:i'],
            'followup_reason' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $patient) {
            // Create the visit record
            $visit = Visit::create([
                'patient_id' => $patient->id,
                'visit_date' => $validated['visit_date'],
                'visit_type' => $validated['visit_type'],
                'check_in_time' => $validated['check_in_time'] ?? null,
                'status' => 'completed',
                'logged_by' => Auth::id(),

                // SOAP notes (combine the new fields into existing structure)
                'subjective' => $validated['reason'] ?? null,
                'objective' => $validated['physical_exam'] ?? null,
                'assessment' => $validated['diagnosis'] ?? null,
                'plan' => $validated['treatment_plan'] ?? null,

                // ICD-10 coding
                'diagnosis_code_id' => $validated['diagnosis_code_id'] ?? null,
                'chief_complaint_id' => $validated['chief_complaint_id'] ?? null,

                // Additional notes
                'notes' => $validated['follow_up_notes'] ?? null,
                'parent_notes_questions' => $validated['parent_concerns'] ?? null,
            ]);

            // Increment usage counters for diagnosis codes and complaints
            // Support both single and multiple selections
            $diagnosisCodeIds = $validated['diagnosis_code_ids'] ?? ($validated['diagnosis_code_id'] ? [$validated['diagnosis_code_id']] : []);
            $chiefComplaintIds = $validated['chief_complaint_ids'] ?? ($validated['chief_complaint_id'] ? [$validated['chief_complaint_id']] : []);

            if (! empty($diagnosisCodeIds)) {
                foreach ($diagnosisCodeIds as $codeId) {
                    DiagnosisCode::find($codeId)?->incrementUsage();
                }
                $visit->diagnosisCodes()->sync($diagnosisCodeIds);
            }

            if (! empty($chiefComplaintIds)) {
                foreach ($chiefComplaintIds as $complaintId) {
                    ChiefComplaint::find($complaintId)?->incrementUsage();
                }
                $visit->chiefComplaints()->sync($chiefComplaintIds);
            }

            // Save vitals if any vital signs were recorded
            if ($this->hasVitals($validated)) {
                VitalSign::create([
                    'patient_id' => $patient->id,
                    'visit_id' => $visit->id,
                    'measurement_datetime' => $validated['visit_date'].' '.($validated['check_in_time'] ?? '00:00'),
                    'temperature' => $validated['temperature'] ?? null,
                    'pulse_rate' => $validated['pulse_rate'] ?? null,
                    'respiratory_rate' => $validated['respiratory_rate'] ?? null,
                    'blood_pressure' => $validated['blood_pressure'] ?? null,
                    'oxygen_saturation' => $validated['oxygen_saturation'] ?? null,
                    'recorded_by' => Auth::id(),
                ]);
            }

            // Save growth if any growth measurements were recorded
            if ($this->hasGrowth($validated)) {
                GrowthRecord::create([
                    'patient_id' => $patient->id,
                    'visit_id' => $visit->id,
                    'measurement_date' => $validated['visit_date'],
                    'weight' => $validated['weight'] ?? null,
                    'height' => $validated['height'] ?? null,
                    'head_circumference' => $validated['head_circumference'] ?? null,
                    'developmental_milestones' => $validated['developmental_notes'] ?? null,
                    'recorded_by' => Auth::id(),
                ]);
            }

            // Save vaccinations if any were administered during visit
            if (! empty($validated['vaccinations'])) {
                foreach ($validated['vaccinations'] as $vaccinationData) {
                    $vaccination = Vaccination::create([
                        'patient_id' => $patient->id,
                        'visit_id' => $visit->id,
                        'vaccine_name' => $vaccinationData['vaccine_name'],
                        'vaccine_manufacturer' => $vaccinationData['vaccine_manufacturer'] ?? null,
                        'batch_number' => $vaccinationData['batch_number'] ?? null,
                        'dose_number' => $vaccinationData['dose_number'],
                        'total_doses_required' => $vaccinationData['total_doses_required'],
                        'administered_date' => $validated['visit_date'],
                        'next_due_date' => $this->calculateNextDueDate($vaccinationData, $validated['visit_date']),
                        'administration_site' => $vaccinationData['administration_site'] ?? null,
                        'administered_by' => $vaccinationData['administered_by'],
                        'adverse_reactions' => $vaccinationData['adverse_reactions'] ?? null,
                        'notes' => $vaccinationData['notes'] ?? null,
                        'inventory_item_id' => $vaccinationData['inventory_item_id'] ?? null,
                    ]);

                    // Auto-deduct from inventory if linked
                    if ($vaccination->inventory_item_id) {
                        $inventoryItem = InventoryItem::find($vaccination->inventory_item_id);
                        if ($inventoryItem && $inventoryItem->quantity > 0) {
                            $inventoryItem->decrement('quantity', 1);

                            // Log the movement
                            $inventoryItem->movements()->create([
                                'movement_type' => 'dispensed',
                                'quantity' => -1,
                                'reason' => "Administered to patient {$patient->first_name} {$patient->last_name} (Visit ID: {$visit->id})",
                                'performed_by' => Auth::id(),
                                'movement_date' => now(),
                            ]);

                            // Check inventory levels and notify
                            $this->checkInventoryLevels($inventoryItem);
                        }
                    }
                }
            }

            // Save prescriptions if any were prescribed during visit
            if (! empty($validated['prescriptions'])) {
                foreach ($validated['prescriptions'] as $prescriptionData) {
                    $prescription = Prescription::create([
                        'patient_id' => $patient->id,
                        'visit_id' => $visit->id,
                        'prescribed_by' => Auth::id(),
                        'medication_name' => $prescriptionData['medication_name'],
                        'generic_name' => $prescriptionData['generic_name'] ?? null,
                        'form' => $prescriptionData['form'],
                        'strength' => $prescriptionData['strength'],
                        'route' => $prescriptionData['route'] ?? 'oral',
                        'dosage' => $prescriptionData['dosage'],
                        'frequency' => $prescriptionData['frequency'],
                        'duration_days' => $prescriptionData['duration_days'] ?? null,
                        'timing' => $prescriptionData['timing'] ?? null,
                        'quantity' => $prescriptionData['quantity'],
                        'unit' => $prescriptionData['unit'] ?? 'tablet',
                        'instructions' => $prescriptionData['instructions'] ?? null,
                        'start_date' => $validated['visit_date'],
                        'end_date' => isset($prescriptionData['duration_days'])
                            ? date('Y-m-d', strtotime($validated['visit_date']." +{$prescriptionData['duration_days']} days"))
                            : null,
                        'is_active' => true,
                        'inventory_item_id' => $prescriptionData['inventory_item_id'] ?? null,
                    ]);

                    // Auto-deduct from inventory if linked
                    if ($prescription->inventory_item_id) {
                        $inventoryItem = InventoryItem::find($prescription->inventory_item_id);
                        if ($inventoryItem && $inventoryItem->quantity >= $prescription->quantity) {
                            $inventoryItem->decrement('quantity', $prescription->quantity);

                            // Log the movement
                            $inventoryItem->movements()->create([
                                'movement_type' => 'dispensed',
                                'quantity' => -$prescription->quantity,
                                'reason' => "Prescribed to patient {$patient->first_name} {$patient->last_name} (Visit ID: {$visit->id})",
                                'performed_by' => Auth::id(),
                                'movement_date' => now(),
                            ]);

                            // Check inventory levels and notify
                            $this->checkInventoryLevels($inventoryItem);
                        }
                    }
                }
            }

            // Create follow-up appointment if requested
            if (! empty($validated['schedule_followup']) && $validated['schedule_followup']) {
                Appointment::create([
                    'patient_id' => $patient->id,
                    'source_visit_id' => $visit->id,
                    'appointment_date' => $validated['followup_date'].' '.$validated['followup_time'],
                    'status' => 'approved', // Auto-approve follow-up appointments
                    'reason' => $validated['followup_reason'] ?? 'Follow-up visit',
                    'notes' => "Follow-up scheduled from visit on {$visit->visit_date->format('M d, Y')}",
                ]);
            }
        });

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Visit recorded successfully with all measurements, vaccinations, and prescriptions.');
    }

    private function calculateNextDueDate(array $vaccinationData, string $administeredDate): ?string
    {
        // If this is not the last dose, estimate next due date
        if ($vaccinationData['dose_number'] < $vaccinationData['total_doses_required']) {
            // Default intervals (can be customized based on vaccine type)
            $intervals = [
                1 => 60,   // 2 months after first dose
                2 => 60,   // 2 months after second dose
                3 => 180,  // 6 months after third dose
                4 => 365,  // 1 year after fourth dose
            ];

            $daysToAdd = $intervals[$vaccinationData['dose_number']] ?? 180;

            return date('Y-m-d', strtotime($administeredDate." +{$daysToAdd} days"));
        }

        return null;
    }

    private function hasVitals(array $data): bool
    {
        return ! empty($data['temperature']) ||
               ! empty($data['pulse_rate']) ||
               ! empty($data['respiratory_rate']) ||
               ! empty($data['blood_pressure']) ||
               ! empty($data['oxygen_saturation']);
    }

    private function hasGrowth(array $data): bool
    {
        return ! empty($data['weight']) ||
               ! empty($data['height']) ||
               ! empty($data['head_circumference']);
    }

    public function show(Patient $patient, Visit $visit): View
    {
        $visit->load(['vitalSigns', 'growthRecords', 'vaccinations', 'prescriptions']);

        return view('admin.patients.visits.show', compact('patient', 'visit'));
    }

    public function edit(Patient $patient, Visit $visit): View
    {
        return view('admin.patients.visits.edit', compact('patient', 'visit'));
    }

    public function update(Request $request, Patient $patient, Visit $visit): RedirectResponse
    {
        $validated = $request->validate([
            'visit_date' => ['required', 'date', 'before_or_equal:today'],
            'visit_type' => ['required', 'in:checkup,sick-visit,immunization,follow-up,emergency'],
            'visit_status' => ['nullable', 'in:scheduled,in-progress,completed'],
            'subjective' => ['nullable', 'string'],
            'objective' => ['nullable', 'string'],
            'assessment' => ['nullable', 'string'],
            'plan' => ['nullable', 'string'],
            'prescriptions' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $visit->update($validated);

        return redirect()
            ->route('admin.patients.visits.show', [$patient, $visit])
            ->with('success', 'Visit record updated successfully.');
    }

    public function destroy(Patient $patient, Visit $visit): RedirectResponse
    {
        $visit->delete();

        return redirect()
            ->route('admin.patients.show', $patient)
            ->with('success', 'Visit record deleted.');
    }

    /**
     * Check inventory levels and create notifications for low stock or out of stock items.
     */
    protected function checkInventoryLevels(InventoryItem $item): void
    {
        // Refresh the item to get updated quantity
        $item->refresh();

        $adminUsers = User::where('role', 'admin')->get();

        if ($item->quantity === 0) {
            // Out of stock notification
            foreach ($adminUsers as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'type' => 'inventory_out_of_stock',
                    'title' => 'Out of Stock Alert',
                    'message' => "{$item->name} is now out of stock.",
                    'data' => [
                        'inventory_item_id' => $item->id,
                        'item_name' => $item->name,
                        'quantity' => 0,
                    ],
                    'is_read' => false,
                ]);
            }
        } elseif ($item->quantity <= $item->minimum_stock) {
            // Low stock notification
            foreach ($adminUsers as $admin) {
                // Only create if not already notified recently (within last hour)
                $recentNotification = Notification::where('user_id', $admin->id)
                    ->where('type', 'inventory_low_stock')
                    ->where('data->inventory_item_id', $item->id)
                    ->where('created_at', '>=', now()->subHour())
                    ->exists();

                if (! $recentNotification) {
                    Notification::create([
                        'user_id' => $admin->id,
                        'type' => 'inventory_low_stock',
                        'title' => 'Low Stock Alert',
                        'message' => "{$item->name} is running low (Only {$item->quantity} {$item->unit} remaining).",
                        'data' => [
                            'inventory_item_id' => $item->id,
                            'item_name' => $item->name,
                            'quantity' => $item->quantity,
                            'minimum_stock' => $item->minimum_stock,
                        ],
                        'is_read' => false,
                    ]);
                }
            }
        }
    }
}
