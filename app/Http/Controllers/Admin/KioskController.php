<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\NfcTag;
use App\Models\Patient;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class KioskController extends Controller
{
    /**
     * Get system user ID for kiosk operations
     */
    private function getSystemUserId(): int
    {
        $user = auth()->user() ?? \App\Models\User::first();

        if (! $user) {
            throw new \Exception('No users found in the system. Please create a user first.');
        }

        $userId = $user->id;

        if (! $userId) {
            throw new \Exception('User ID not found.');
        }

        return $userId;
    }

    /**
     * Create a visit record
     */
    private function createVisit(int $patientId, ?int $appointmentId, string $visitType, int $loggedBy, ?string $notes = null): Visit
    {
        return Visit::create([
            'patient_id' => $patientId,
            'appointment_id' => $appointmentId,
            'visit_date' => today(),
            'check_in_time' => now(),
            'visit_type' => $visitType,
            'status' => 'checked_in',
            'logged_by' => $loggedBy,
            'notes' => $notes,
        ]);
    }

    /**
     * Log kiosk activity to audit log
     */
    private function logKioskActivity(int $userId, string $action, string $modelType, int $modelId, string $description, array $newValues): void
    {
        AuditLog::create([
            'user_id' => $userId,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'new_values' => $newValues,
        ]);
    }

    /**
     * Format patient data for JSON response
     */
    private function formatPatientData(Patient $patient): array
    {
        return [
            'id' => $patient->id,
            'first_name' => $patient->first_name,
            'last_name' => $patient->last_name,
            'date_of_birth' => $patient->date_of_birth ? Carbon::parse($patient->date_of_birth)->format('M d, Y') : null,
        ];
    }

    /**
     * Format visit data for JSON response
     */
    private function formatVisitData(Visit $visit): array
    {
        return [
            'id' => $visit->id,
            'visit_type' => $visit->visit_type,
            'check_in_time' => $visit->check_in_time->format('g:i A'),
        ];
    }

    /**
     * Find NFC tag or return error response
     */
    private function findNfcTagOrFail(string $tagUid): NfcTag|JsonResponse
    {
        $nfcTag = NfcTag::where('tag_uid', $tagUid)
            ->where('is_active', true)
            ->first();

        if (! $nfcTag || ! $nfcTag->patient_id) {
            return response()->json([
                'success' => false,
                'message' => 'NFC tag not recognized. Please contact staff for assistance.',
            ], 404);
        }

        return $nfcTag;
    }

    /**
     * Display kiosk mode (full-screen interface for reception desk)
     */
    public function index(): View
    {
        return view('admin.kiosk.index');
    }

    /**
     * Display new check-in kiosk interface
     */
    public function checkinPage(): View
    {
        return view('admin.kiosk.checkin');
    }

    /**
     * Display patient queue dashboard for doctors
     */
    public function queue(): View
    {
        // Get current slot
        $currentSlot = \App\Models\AppointmentSlot::getCurrentSlot();

        // Get all appointments checked in today
        $checkedInAppointments = Appointment::with(['patient', 'appointmentSlot'])
            ->whereDate('appointment_date', today())
            ->where('status', 'checked_in')
            ->orderBy('appointment_date')
            ->get();

        // Get walk-in visits checked in today
        $walkInVisits = Visit::with('patient')
            ->whereDate('visit_date', today())
            ->where('status', 'checked_in')
            ->whereNull('appointment_id')
            ->orderBy('check_in_time')
            ->get();

        // Get in-progress visits (currently being seen by doctor)
        $inProgressVisits = Visit::with('patient')
            ->whereDate('visit_date', today())
            ->where('status', 'in_consultation')
            ->orderBy('updated_at', 'desc')
            ->get();

        // Get all slots for today with their capacity
        $todaySlots = \App\Models\AppointmentSlot::forDay(strtolower(today()->format('l')));

        $slotsWithCapacity = $todaySlots->map(function ($slot) {
            $booked = $slot->getBookedCount(today());
            $available = $slot->getAvailableCapacity(today());

            return [
                'slot' => $slot,
                'booked' => $booked,
                'available' => $available,
                'percentage' => $slot->max_capacity > 0 ? round(($booked / $slot->max_capacity) * 100) : 0,
                'is_full' => $available <= 0,
            ];
        });

        // Check if current slot is full
        $currentSlotFull = false;
        if ($currentSlot) {
            $currentSlotAvailable = $currentSlot->getAvailableCapacity(today());
            $currentSlotFull = $currentSlotAvailable <= 0;
        }

        // Get available slots (not full) for today
        $availableSlots = $slotsWithCapacity->filter(function ($slotData) {
            return ! $slotData['is_full'] && $slotData['available'] > 0;
        });

        return view('admin.kiosk.queue', compact(
            'currentSlot',
            'checkedInAppointments',
            'walkInVisits',
            'inProgressVisits',
            'slotsWithCapacity',
            'currentSlotFull',
            'availableSlots'
        ));
    }

    public function finishedConsultations(Request $request): View
    {
        // Get date range from request, default to today
        $startDate = $request->input('start_date', today()->toDateString());
        $endDate = $request->input('end_date', today()->toDateString());

        // Get completed visits for the date range
        $finishedVisits = Visit::with(['patient', 'appointment.appointmentSlot', 'vitalSigns', 'growthRecords'])
            ->whereBetween('visit_date', [$startDate, $endDate])
            ->where('status', 'completed')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.kiosk.finished', compact('finishedVisits', 'startDate', 'endDate'));
    }

    /**
     * Handle check-in via NFC tag scan
     */
    public function checkIn(Request $request): JsonResponse
    {
        $request->validate([
            'tag_uid' => ['required', 'string'],
        ]);

        try {
            $nfcTag = $this->findNfcTagOrFail($request->tag_uid);
            if ($nfcTag instanceof JsonResponse) {
                return $nfcTag;
            }

            $patient = $nfcTag->patient;
            $systemUserId = $this->getSystemUserId();

            // Check if patient already checked in today
            $existingVisit = Visit::where('patient_id', $patient->id)
                ->whereDate('visit_date', today())
                ->where('status', 'checked_in')
                ->first();

            if ($existingVisit) {
                return response()->json([
                    'success' => false,
                    'message' => "{$patient->full_name} is already checked in today at {$existingVisit->check_in_time->format('g:i A')}.",
                    'patient' => $this->formatPatientData($patient),
                ], 400);
            }

            // Get current time slot
            $currentSlot = \App\Models\AppointmentSlot::getCurrentSlot();

            if (! $currentSlot) {
                return response()->json([
                    'success' => false,
                    'message' => 'Clinic is currently closed. No available time slots.',
                ], 403);
            }

            // Check for CONFIRMED appointment for the CURRENT time slot only
            $appointment = Appointment::where('patient_id', $patient->id)
                ->whereDate('appointment_date', today())
                ->where('status', 'confirmed')
                ->where('appointment_slot_id', $currentSlot->id)
                ->first();

            // If no confirmed appointment for current slot, check current slot capacity for walk-ins
            if (! $appointment) {
                $availableCapacity = $currentSlot->getAvailableCapacity(today());

                if ($availableCapacity <= 0) {
                    // Get all slots for today with their capacity
                    $todaySlots = \App\Models\AppointmentSlot::forDay(strtolower(today()->format('l')));
                    $availableSlots = [];

                    foreach ($todaySlots as $slot) {
                        $slotAvailable = $slot->getAvailableCapacity(today());
                        if ($slotAvailable > 0) {
                            $availableSlots[] = [
                                'time_range' => $slot->time_range,
                                'available' => $slotAvailable,
                                'max_capacity' => $slot->max_capacity,
                            ];
                        }
                    }

                    $message = "Current time slot ({$currentSlot->time_range}) is full. Please wait for the next slot or make an appointment.";

                    if (count($availableSlots) > 0) {
                        $message .= "\n\nAvailable time slots for today:\n";
                        foreach ($availableSlots as $slot) {
                            $message .= "• {$slot['time_range']}: {$slot['available']}/{$slot['max_capacity']} slots available\n";
                        }
                    } else {
                        $message .= "\n\nAll time slots for today are full. Please schedule an appointment for another day.";
                    }

                    return response()->json([
                        'success' => false,
                        'message' => $message,
                        'current_slot' => $currentSlot->time_range,
                        'capacity' => "{$currentSlot->getBookedCount(today())}/{$currentSlot->max_capacity}",
                        'available_slots' => $availableSlots,
                    ], 403);
                }
            }

            // Create visit record (status: checked_in, not completed!)
            $visit = $this->createVisit(
                $patient->id,
                $appointment?->id,
                $appointment ? 'checkup' : 'checkup',
                $systemUserId
            );

            // Update appointment status to checked_in (not completed!)
            if ($appointment) {
                $appointment->update([
                    'status' => 'checked_in',
                    'notes' => ($appointment->notes ? $appointment->notes."\n\n" : '').
                              'Patient checked in via kiosk at '.now()->format('g:i A'),
                ]);
            }

            // Log the check-in
            $this->logKioskActivity(
                $systemUserId,
                'kiosk_checkin',
                Visit::class,
                $visit->id,
                "Patient {$patient->full_name} checked in via kiosk using tag {$request->tag_uid}",
                [
                    'patient' => $patient->full_name,
                    'tag_uid' => $request->tag_uid,
                    'visit_type' => $visit->visit_type,
                    'appointment_id' => $appointment?->id,
                ]
            );

            return response()->json([
                'success' => true,
                'patient' => $this->formatPatientData($patient),
                'visit' => $this->formatVisitData($visit),
                'appointment' => $appointment ? [
                    'id' => $appointment->id,
                    'appointment_date' => $appointment->appointment_date,
                    'reason' => $appointment->reason,
                    'status' => $appointment->status,
                ] : null,
            ]);
        } catch (\Exception $e) {
            Log::error('Kiosk check-in error: '.$e->getMessage(), [
                'tag_uid' => $request->tag_uid,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during check-in.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Handle walk-in check-in (existing patient or new patient without tag)
     */
    public function walkIn(Request $request): JsonResponse
    {
        $request->validate([
            'patient_id' => ['nullable', 'exists:patients,id'],
            'name' => ['required_without:patient_id', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'purpose' => ['nullable', 'string'],
        ]);

        try {
            $systemUserId = $this->getSystemUserId();

            // FLOW 2: NFC Check-In (Walk-In, No Appointment)
            // Check current slot capacity FIRST before allowing walk-in
            $currentSlot = \App\Models\AppointmentSlot::getCurrentSlot();

            if (! $currentSlot) {
                return response()->json([
                    'success' => false,
                    'message' => 'Clinic is currently closed. No available time slots.',
                ], 403);
            }

            $availableCapacity = $currentSlot->getAvailableCapacity(today());

            if ($availableCapacity <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Current time slot ({$currentSlot->time_range}) is full ({$currentSlot->getBookedCount(today())}/{$currentSlot->max_capacity} patients). Please wait for the next slot.",
                    'current_slot' => $currentSlot->time_range,
                    'capacity_full' => true,
                ], 403);
            }

            // Get or create patient
            if ($request->patient_id) {
                // Existing patient (from search)
                $patient = Patient::findOrFail($request->patient_id);

                // Check if patient already checked in today
                $existingVisit = Visit::where('patient_id', $patient->id)
                    ->whereDate('visit_date', today())
                    ->where('status', 'checked_in')
                    ->first();

                if ($existingVisit) {
                    return response()->json([
                        'success' => false,
                        'message' => "Patient {$patient->full_name} has already checked in today at {$existingVisit->check_in_time->format('g:i A')}.",
                    ], 400);
                }
            } else {
                // New patient (from walk-in form)
                $nameParts = explode(' ', trim($request->name), 2);

                $patient = Patient::create([
                    'first_name' => $nameParts[0],
                    'last_name' => $nameParts[1] ?? '',
                    'date_of_birth' => now()->subYears(25), // Default age, can be updated later
                    'contact_number' => $request->contact_number,
                    'medical_notes' => $request->purpose ? 'Walk-in on '.now()->format('M d, Y g:i A')."\nPurpose: ".$request->purpose : null,
                    'verification_status' => 'pending',
                    'created_via_appointment' => false,
                ]);
            }

            // Create minimal visit record (status: checked_in)
            $visit = $this->createVisit(
                $patient->id,
                null,
                'checkup',
                $systemUserId,
                $request->purpose
            );

            // Patient added to queue as walk-in
            $this->logKioskActivity(
                $systemUserId,
                'kiosk_walkin',
                Visit::class,
                $visit->id,
                "Walk-in patient {$patient->full_name} checked in via kiosk",
                [
                    'patient_name' => $patient->full_name,
                    'contact_number' => $request->contact_number,
                    'current_slot' => $currentSlot->time_range,
                    'slot_capacity' => "{$currentSlot->getBookedCount(today())}/{$currentSlot->max_capacity}",
                ]
            );

            return response()->json([
                'success' => true,
                'patient' => [
                    'id' => $patient->id,
                    'first_name' => $patient->first_name,
                    'last_name' => $patient->last_name,
                    'full_name' => $patient->full_name,
                    'contact_number' => $patient->contact_number,
                ],
                'visit' => $this->formatVisitData($visit),
                'appointment' => null,
                'message' => "Checked in successfully. Current slot: {$currentSlot->time_range}",
            ]);
        } catch (\Exception $e) {
            Log::error('Walk-in check-in error: '.$e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred during walk-in check-in.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Display regular NFC scan page with sidebar
     */
    public function scanPage(): View
    {
        return view('admin.nfc-scan.index');
    }

    /**
     * Process NFC tag scan and return patient information
     */
    public function processScan(Request $request): JsonResponse
    {
        $request->validate([
            'tag_uid' => ['required', 'string'],
        ]);

        $tagUid = $request->input('tag_uid');

        // Find NFC tag
        $nfcTag = NfcTag::where('tag_uid', $tagUid)->first();

        if (! $nfcTag) {
            return response()->json([
                'success' => false,
                'message' => 'NFC tag not found in system.',
            ], 404);
        }

        if (! $nfcTag->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'NFC tag is inactive.',
            ], 403);
        }

        if (! $nfcTag->patient_id) {
            return response()->json([
                'success' => false,
                'message' => 'NFC tag is not assigned to any patient.',
            ], 404);
        }

        // Update scan timestamp
        $nfcTag->update([
            'last_scanned_at' => now(),
            'last_scanned_by' => $request->user()->id,
        ]);

        // Load patient with relationships
        $patient = Patient::with([
            'nfcTag',
            'appointments' => function ($query) {
                $query->whereDate('appointment_date', today())
                    ->orderBy('appointment_time');
            },
        ])->find($nfcTag->patient_id);

        // Auto-confirm any pending appointments on scan
        if ($patient->appointments) {
            foreach ($patient->appointments as $appointment) {
                if ($appointment->status === 'pending') {
                    $appointment->update([
                        'status' => 'confirmed',
                        'notes' => ($appointment->notes ? $appointment->notes."\n\n" : '').
                                  'Auto-confirmed via NFC scan at '.now()->format('M d, Y g:i A'),
                    ]);
                }
            }
        }

        // Log scan
        $this->logKioskActivity(
            $request->user()->id,
            'nfc_scan',
            NfcTag::class,
            $nfcTag->id,
            "NFC tag {$nfcTag->tag_uid} scanned for patient {$patient->first_name} {$patient->last_name}",
            [
                'patient_id' => $patient->id,
                'patient_name' => $patient->first_name.' '.$patient->last_name,
                'scanned_at' => now()->toIso8601String(),
            ]
        );

        return response()->json([
            'success' => true,
            'patient' => [
                'id' => $patient->id,
                'name' => $patient->first_name.' '.$patient->last_name,
                'date_of_birth' => Carbon::parse($patient->date_of_birth)->format('M d, Y'),
                'age' => Carbon::parse($patient->date_of_birth)->age,
                'gender' => ucfirst($patient->gender),
                'contact_number' => $patient->contact_number,
                'address' => implode(', ', array_filter([
                    $patient->address_line_1,
                    $patient->barangay,
                    $patient->city,
                ])),
            ],
            'appointments' => $patient->appointments->map(function ($appointment) {
                return [
                    'id' => $appointment->id,
                    'time' => Carbon::parse($appointment->appointment_time)->format('g:i A'),
                    'reason' => $appointment->reason,
                    'status' => $appointment->status,
                ];
            }),
        ]);
    }

    /**
     * Log walk-in visit (no scheduled appointment)
     */
    public function logWalkIn(Request $request): JsonResponse
    {
        $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::beginTransaction();
        try {
            $visit = $this->createVisit(
                $request->patient_id,
                null,
                'checkup',
                $request->user()->id,
                $request->notes
            );

            // Log activity
            $this->logKioskActivity(
                $request->user()->id,
                'walk_in',
                Visit::class,
                $visit->id,
                "Walk-in visit logged for patient ID {$request->patient_id}",
                [
                    'patient_id' => $request->patient_id,
                    'check_in_time' => now()->format('H:i:s'),
                    'notes' => $request->notes,
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Walk-in visit logged successfully.',
                'visit_id' => $visit->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to log walk-in visit: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Complete a visit (check out)
     */
    public function completeVisit(Request $request): JsonResponse
    {
        $request->validate([
            'visit_id' => ['required', 'exists:visits,id'],
        ]);

        DB::beginTransaction();
        try {
            $visit = Visit::findOrFail($request->visit_id);

            // Update visit
            $visit->update([
                'check_out_time' => now()->format('H:i:s'),
                'status' => 'completed',
            ]);

            // Update appointment if it exists
            if ($visit->appointment_id) {
                Appointment::where('id', $visit->appointment_id)
                    ->update(['status' => 'completed']);
            }

            // Log activity
            $this->logKioskActivity(
                $request->user()->id,
                'complete_visit',
                Visit::class,
                $visit->id,
                "Visit ID {$visit->id} completed",
                [
                    'check_out_time' => now()->format('H:i:s'),
                    'status' => 'completed',
                ]
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Visit completed successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to complete visit: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get today's visits
     */
    public function todaysVisits(): JsonResponse
    {
        $visits = Visit::with(['patient', 'appointment'])
            ->whereDate('visit_date', today())
            ->orderBy('check_in_time', 'desc')
            ->get();

        return response()->json($visits);
    }

    /**
     * Get queue counts for AJAX polling
     */
    public function queueCount(): JsonResponse
    {
        $checkedIn = Appointment::whereDate('appointment_date', today())
            ->where('status', 'checked_in')
            ->count();

        $walkIns = Visit::whereDate('visit_date', today())
            ->where('status', 'checked_in')
            ->whereNull('appointment_id')
            ->count();

        $inProgress = Visit::whereDate('visit_date', today())
            ->where('status', 'in_consultation')
            ->count();

        $totalQueue = $checkedIn + $walkIns;

        return response()->json([
            'count' => $totalQueue,
            'checked_in_appointments' => $checkedIn,
            'walk_ins' => $walkIns,
            'in_progress' => $inProgress,
            'total_queue' => $totalQueue,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
