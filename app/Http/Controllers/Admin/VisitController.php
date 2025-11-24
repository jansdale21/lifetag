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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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

        // Get appointment_id if provided (from queue dashboard)
        $appointmentId = request()->query('appointment_id');
        $appointment = $appointmentId ? Appointment::find($appointmentId) : null;

        // Get appointment slots for follow-up scheduling
        $appointmentSlots = \App\Models\AppointmentSlot::where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.visits.create', compact('patient', 'commonVaccines', 'administrators', 'vaccineInventory', 'medicineInventory', 'chiefComplaints', 'diagnosisCodes', 'appointment', 'appointmentSlots'));
    }

    public function store(Request $request, Patient $patient): RedirectResponse
    {
        $validated = $request->validate([
            // Visit basics
            'visit_date' => ['required', 'date', 'before_or_equal:today'],
            'visit_type' => ['required', 'in:checkup,sick_visit,vaccination,follow_up,consultation'],
            'check_in_time' => ['nullable', 'date_format:H:i'],
            'reason' => ['nullable', 'string'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],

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
            'followup_slot_id' => ['nullable', 'required_if:schedule_followup,true', 'exists:appointment_slots,id'],
            'followup_reason' => ['nullable', 'string'],
        ]);

        try {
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
                        $prescriptionType = $prescriptionData['prescription_type'] ?? 'inventory';
                        $isCustom = $prescriptionType === 'custom';

                        $prescription = Prescription::create([
                            'patient_id' => $patient->id,
                            'visit_id' => $visit->id,
                            'prescribed_by' => Auth::id(),
                            'prescription_type' => $prescriptionType,
                            'is_custom' => $isCustom,
                            'medication_name' => $prescriptionData['medication_name'],
                            'generic_name' => $prescriptionData['generic_name'] ?? null,
                            'form' => $prescriptionData['form'] ?? null,
                            'strength' => $prescriptionData['strength'] ?? null,
                            'route' => $prescriptionData['route'] ?? 'oral',
                            'dosage' => $prescriptionData['dosage'],
                            'frequency' => $prescriptionData['frequency'],
                            'duration_days' => $prescriptionData['duration_days'] ?? null,
                            'timing' => $prescriptionData['timing'] ?? null,
                            'quantity' => $prescriptionData['quantity'] ?? null,
                            'unit' => $prescriptionData['unit'] ?? 'tablet',
                            'instructions' => $prescriptionData['instructions'] ?? null,
                            'start_date' => $validated['visit_date'],
                            'end_date' => isset($prescriptionData['duration_days'])
                                ? date('Y-m-d', strtotime($validated['visit_date']." +{$prescriptionData['duration_days']} days"))
                                : null,
                            'is_active' => true,
                            'inventory_item_id' => $isCustom ? null : ($prescriptionData['inventory_item_id'] ?? null),
                        ]);

                        // Auto-deduct from inventory ONLY for inventory-based prescriptions
                        if (! $isCustom && $prescription->inventory_item_id) {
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
                        'appointment_date' => $validated['followup_date'],
                        'appointment_slot_id' => $validated['followup_slot_id'],
                        'status' => 'confirmed', // Auto-confirm follow-up appointments
                        'reason' => $validated['followup_reason'] ?? 'Follow-up visit',
                        'notes' => "Follow-up scheduled from visit on {$visit->visit_date->format('M d, Y')}",
                    ]);
                }

                // Mark related appointment as completed if provided
                if (! empty($validated['appointment_id'])) {
                    $appointment = Appointment::find($validated['appointment_id']);
                    if ($appointment && in_array($appointment->status, ['checked_in', 'in_consultation'])) {
                        $appointment->update(['status' => 'completed']);
                    }
                }

                // Auto-send prescription emails to parents if prescriptions were created
                if (! empty($validated['prescriptions'])) {
                    $this->sendPrescriptionEmails($patient, $visit);
                }
            });

            return redirect()
                ->route('admin.patients.show', $patient)
                ->with('success', 'Visit recorded successfully with all measurements, vaccinations, and prescriptions.');
        } catch (\Exception $e) {
            Log::error('Error saving visit', [
                'error' => $e->getMessage(),
                'patient_id' => $patient->id,
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to save visit: '.$e->getMessage());
        }
    }

    private function sendPrescriptionEmails(Patient $patient, Visit $visit): void
    {
        // Get verified parent emails
        $parentEmails = $patient->parents()
            ->where('verification_status', 'verified')
            ->pluck('email')
            ->filter()
            ->toArray();

        if (empty($parentEmails)) {
            return;
        }

        // Send a single email with all prescriptions from this visit
        $visit->load('prescriptions');
        if ($visit->prescriptions->isNotEmpty()) {
            try {
                foreach ($parentEmails as $email) {
                    Mail::to($email)->send(new \App\Mail\VisitPrescriptionsEmail($visit));
                }
            } catch (\Exception $e) {
                Log::error('Failed to send visit prescriptions email', [
                    'visit_id' => $visit->id,
                    'patient_id' => $patient->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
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
        $visit->load([
            'vitalSigns',
            'growthRecords',
            'vaccinations',
            'prescriptions.inventoryItem',
            'chiefComplaints',
            'diagnosisCodes',
        ]);

        return view('admin.patients.visits.show', compact('patient', 'visit'));
    }

    public function edit(Patient $patient, Visit $visit): View
    {
        return view('admin.patients.visits.edit', compact('patient', 'visit'));
    }

    /**
     * Quick edit for standalone route (from queue)
     */
    public function quickEdit(Visit $visit)
    {
        $patient = $visit->patient;

        // Mark visit as in-progress
        if ($visit->status === 'checked_in') {
            $visit->update(['status' => 'in_consultation']);

            // Redirect to patient details first so doctor can review history
            return redirect()->route('admin.patients.show', $patient)
                ->with('resumeVisit', $visit->id)
                ->with('info', 'Review patient history below. Click "Resume Consultation" when ready to continue.');
        }

        // Prepare all data needed for the view (same as create method)
        $commonVaccines = [
            'BCG (Bacillus Calmette-Guérin)' => ['doses' => 1, 'site' => 'left_arm'],
            'Hepatitis B' => ['doses' => 3, 'site' => 'right_thigh'],
            'DPT (Diphtheria, Pertussis, Tetanus)' => ['doses' => 3, 'site' => 'left_thigh'],
            'OPV (Oral Polio Vaccine)' => ['doses' => 3, 'site' => 'oral'],
            'Hib (Haemophilus influenzae type b)' => ['doses' => 3, 'site' => 'right_arm'],
            'Pneumococcal' => ['doses' => 3, 'site' => 'left_thigh'],
            'Rotavirus' => ['doses' => 2, 'site' => 'oral'],
            'MMR (Measles, Mumps, Rubella)' => ['doses' => 2, 'site' => 'right_arm'],
            'Varicella (Chickenpox)' => ['doses' => 2, 'site' => 'left_arm'],
            'Hepatitis A' => ['doses' => 2, 'site' => 'right_arm'],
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

        $chiefComplaints = ChiefComplaint::common()->get();
        $diagnosisCodes = DiagnosisCode::common()->get();

        $appointment = $visit->appointment;

        $appointmentSlots = \App\Models\AppointmentSlot::where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.visits.create', compact('patient', 'visit', 'commonVaccines', 'administrators', 'vaccineInventory', 'medicineInventory', 'chiefComplaints', 'diagnosisCodes', 'appointment', 'appointmentSlots'));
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

    /**
     * Quick update for standalone route (from queue)
     */
    public function quickUpdate(Request $request, Visit $visit): RedirectResponse
    {
        $patient = $visit->patient;

        // Use the same validation and logic as regular update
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

        // Redirect back to queue instead of patient show page
        return redirect()
            ->route('admin.kiosk.queue')
            ->with('success', 'Visit completed successfully.');
    }

    public function destroy(Patient $patient, Visit $visit): RedirectResponse
    {
        $visit->delete();

        // Check if request came from queue, redirect back there
        if (request()->headers->get('referer') && str_contains(request()->headers->get('referer'), 'kiosk/queue')) {
            return redirect()
                ->route('admin.kiosk.queue')
                ->with('success', 'Patient removed from queue.');
        }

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

    /**
     * Display trashed visits.
     */
    public function trashed(Request $request): View
    {
        $query = Visit::onlyTrashed()->with(['patient']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('chief_complaint', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('patient', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        $visits = $query->latest('deleted_at')->paginate(15);

        return view('admin.visits.trashed', compact('visits'));
    }

    /**
     * Restore a soft deleted visit.
     */
    public function restore(string $id): RedirectResponse
    {
        $visit = Visit::onlyTrashed()->findOrFail($id);
        $visit->restore();

        return redirect()
            ->route('admin.visits.trashed')
            ->with('success', 'Visit restored successfully.');
    }

    /**
     * Permanently delete a visit.
     */
    public function forceDelete(string $id): RedirectResponse
    {
        $visit = Visit::onlyTrashed()->findOrFail($id);
        $visit->forceDelete();

        return redirect()
            ->route('admin.visits.trashed')
            ->with('success', 'Visit permanently deleted.');
    }

    /**
     * Print combined prescription for all medications in a visit.
     */
    public function printPrescription(Visit $visit): View
    {
        $visit->load(['patient', 'prescriptions']);

        return view('admin.visits.print-prescription', compact('visit'));
    }

    /**
     * Email combined prescription for all medications in a visit.
     */
    public function emailPrescription(Visit $visit)
    {
        $visit->load(['patient', 'prescriptions']);

        // Get parent emails from verified parent links
        $parentEmails = $visit->patient->parents()
            ->wherePivot('verification_status', 'verified')
            ->pluck('email')
            ->filter()
            ->toArray();

        Log::info('Email prescription attempt', [
            'visit_id' => $visit->id,
            'patient_id' => $visit->patient_id,
            'parent_emails' => $parentEmails,
        ]);

        if (empty($parentEmails)) {
            return response()->json([
                'success' => false,
                'message' => 'No verified parent email addresses found for this patient. Please add and verify a parent account first.',
            ], 400);
        }

        try {
            foreach ($parentEmails as $email) {
                Mail::to($email)->send(new \App\Mail\VisitPrescriptionsEmail($visit));
                Log::info('Email sent to parent', ['email' => $email]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Prescription sent successfully to '.count($parentEmails).' parent(s).',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send prescription email', [
                'error' => $e->getMessage(),
                'visit_id' => $visit->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: '.$e->getMessage(),
            ], 500);
        }
    }
}
