<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NfcTag;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * NFC Tag Management Controller
 *
 * This controller manages NFC tags used for patient identification.
 *
 * WORKFLOW:
 * 1. Create tag in system (auto-generates UID like "NFC-A1B2C3D4E5F6")
 * 2. Write UID to physical NFC tag using:
 *    - Mobile: NFC Tools app (Android/iOS)
 *    - Desktop: USB NFC reader + TagWriter software
 *    - Bulk: Pre-programmed tags from supplier
 * 3. Assign tag to patient (optional)
 * 4. Scan tag to access patient records
 *
 * SCANNING:
 * - scan() method simulates NFC scan for testing
 * - In production: integrate with NFC reader SDK/hardware
 * - Scanning updates last_scanned_at and last_scanned_by_user_id
 * - Use scan events to pull up patient records, log access, etc.
 */
class NfcTagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = NfcTag::query()->with(['patient', 'lastScannedBy']);

        // Search functionality - search by tag UID or patient name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(tag_uid) LIKE ?', ['%'.strtolower($search).'%'])
                    ->orWhereHas('patient', function ($q) use ($search) {
                        $q->whereRaw('LOWER(first_name) LIKE ?', ['%'.strtolower($search).'%'])
                            ->orWhereRaw('LOWER(last_name) LIKE ?', ['%'.strtolower($search).'%']);
                    });
            });
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Filter by assignment status
        if ($request->filled('assigned')) {
            $assigned = $request->boolean('assigned');
            if ($assigned) {
                $query->whereNotNull('patient_id');
            } else {
                $query->whereNull('patient_id');
            }
        }

        // Sort
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $nfcTags = $query->paginate(15)->withQueryString();

        return view('admin.nfc-tags.index', compact('nfcTags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        // Pre-select patient if patient_id is provided in query
        $selectedPatientId = $request->input('patient_id');

        // Get patients without tags
        $patients = Patient::whereDoesntHave('nfcTag')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        // Create empty NfcTag instance for form
        $nfcTag = new NfcTag;

        return view('admin.nfc-tags.create', compact('patients', 'selectedPatientId', 'nfcTag'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tag_uid' => ['required', 'string', 'unique:nfc_tags,tag_uid', 'max:255'],
            'patient_id' => ['nullable', 'exists:patients,id', 'unique:nfc_tags,patient_id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Handle checkbox: if not present, it means unchecked (false)
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $nfcTag = NfcTag::create($validated);

        // Clear the cached scan after successful registration
        cache()->forget('nfc_last_scan');

        return redirect()
            ->route('admin.nfc-tags.show', $nfcTag)
            ->with('success', 'NFC tag registered successfully! Tag UID: '.$nfcTag->tag_uid);
    }

    /**
     * Display the specified resource.
     */
    public function show(NfcTag $nfcTag): View
    {
        $nfcTag->load(['patient', 'lastScannedBy']);

        return view('admin.nfc-tags.show', compact('nfcTag'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NfcTag $nfcTag): View
    {
        // Show patients without tags + current patient (if assigned)
        $patients = Patient::whereDoesntHave('nfcTag')
            ->orWhere('id', $nfcTag->patient_id)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $selectedPatientId = null; // No pre-selection for edit, use existing patient

        return view('admin.nfc-tags.edit', compact('nfcTag', 'patients', 'selectedPatientId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NfcTag $nfcTag): RedirectResponse
    {
        $validated = $request->validate([
            'tag_uid' => ['required', 'string', 'unique:nfc_tags,tag_uid,'.$nfcTag->id, 'max:255'],
            'patient_id' => [
                'nullable',
                'exists:patients,id',
                function ($attribute, $value, $fail) use ($nfcTag) {
                    if ($value) {
                        // Check if this patient has another tag (not the current one)
                        $existingTag = \App\Models\NfcTag::where('patient_id', $value)
                            ->where('id', '!=', $nfcTag->id)
                            ->first();

                        if ($existingTag) {
                            $fail('This patient already has another NFC tag assigned.');
                        }
                    }
                },
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Handle checkbox: if not present, it means unchecked (false)
        $validated['is_active'] = $request->has('is_active') ? true : false;

        $nfcTag->update($validated);

        return redirect()
            ->route('admin.nfc-tags.show', $nfcTag)
            ->with('success', 'NFC tag updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NfcTag $nfcTag): RedirectResponse
    {
        // Prevent deletion if tag is assigned to a patient
        if ($nfcTag->patient_id) {
            return redirect()
                ->back()
                ->with('error', 'Cannot delete NFC tag that is assigned to a patient. Please unassign the tag first.');
        }

        $nfcTag->delete();

        return redirect()
            ->route('admin.nfc-tags.index')
            ->with('success', 'NFC tag deleted successfully.');
    }

    /**
     * Receive scan notification from NFC scanner for tag registration
     */
    public function notifyScan(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'tag_uid' => 'required|string',
            'hardware_uid' => 'nullable|string',
            'card_type' => 'nullable|string',
        ]);

        // Store scan in cache for 60 seconds
        $scanData = [
            'uid' => $request->tag_uid,
            'hardware_uid' => $request->hardware_uid,
            'card_type' => $request->card_type,
            'timestamp' => now()->toIso8601String(),
        ];

        cache()->put('nfc_last_scan', $scanData, now()->addSeconds(60));

        return response()->json([
            'success' => true,
            'message' => 'Scan received',
            'data' => $scanData,
        ]);
    }

    /**
     * Get last scan for tag registration page
     */
    public function getLastScan(): \Illuminate\Http\JsonResponse
    {
        $scanData = cache()->get('nfc_last_scan');

        if (! $scanData) {
            return response()->json([
                'has_scan' => false,
                'message' => 'No recent scan',
            ]);
        }

        return response()->json([
            'has_scan' => true,
            'scan' => $scanData,
        ]);
    }

    /**
     * Clear last scan
     */
    public function clearLastScan(): \Illuminate\Http\JsonResponse
    {
        cache()->forget('nfc_last_scan');

        return response()->json([
            'success' => true,
            'message' => 'Scan cleared',
        ]);
    }

    /**
     * Check scanner status and get last scanned tag
     */
    public function scannerStatus(): \Illuminate\Http\JsonResponse
    {
        // Check if scanner file exists (created by nfc-scanner.js)
        $scannerFile = storage_path('app/nfc-scanner-status.json');

        if (! file_exists($scannerFile)) {
            return response()->json([
                'running' => false,
                'message' => 'Scanner not running',
            ]);
        }

        // Check if file is recent (within last 10 seconds)
        $lastModified = filemtime($scannerFile);
        if (time() - $lastModified > 10) {
            return response()->json([
                'running' => false,
                'message' => 'Scanner appears offline',
            ]);
        }

        $status = json_decode(file_get_contents($scannerFile), true);

        return response()->json([
            'running' => true,
            'last_scan' => $status['last_scan'] ?? null,
            'message' => 'Scanner active',
        ]);
    }

    /**
     * Simulate NFC tag scan.
     */
    public function scan(Request $request, NfcTag $nfcTag): RedirectResponse
    {
        $nfcTag->update([
            'last_scanned_at' => now(),
            'last_scanned_by' => $request->user()->id,
        ]);

        return redirect()
            ->back()
            ->with('success', 'NFC tag scanned successfully. Last scanned: '.now()->format('M d, Y @ h:i A'));
    }

    /**
     * Toggle NFC tag active status.
     */
    public function toggleStatus(NfcTag $nfcTag): RedirectResponse
    {
        $nfcTag->update([
            'is_active' => ! $nfcTag->is_active,
        ]);

        $status = $nfcTag->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->back()
            ->with('success', "NFC tag {$status} successfully.");
    }

    /**
     * Assign NFC tag to patient.
     */
    public function assign(Request $request, NfcTag $nfcTag): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id', 'unique:nfc_tags,patient_id'],
        ]);

        $nfcTag->update($validated);

        return redirect()
            ->route('admin.nfc-tags.show', $nfcTag)
            ->with('success', 'NFC tag assigned to patient successfully.');
    }

    /**
     * Unassign NFC tag from patient.
     */
    public function unassign(NfcTag $nfcTag): RedirectResponse
    {
        $nfcTag->update(['patient_id' => null]);

        return redirect()
            ->route('admin.nfc-tags.show', $nfcTag)
            ->with('success', 'NFC tag unassigned from patient successfully.');
    }

    /**
     * Display trashed NFC tags.
     */
    public function trashed(Request $request): View
    {
        $query = NfcTag::onlyTrashed()->with(['patient', 'lastScannedBy']);

        if ($search = $request->input('search')) {
            $query->where('tag_uid', 'like', "%{$search}%");
        }

        $nfcTags = $query->latest('deleted_at')->paginate(15);

        return view('admin.nfc-tags.trashed', compact('nfcTags'));
    }

    /**
     * Restore a soft deleted NFC tag.
     */
    public function restore(string $id): RedirectResponse
    {
        $nfcTag = NfcTag::onlyTrashed()->findOrFail($id);
        $nfcTag->restore();

        return redirect()
            ->route('admin.nfc-tags.trashed')
            ->with('success', 'NFC tag restored successfully.');
    }

    /**
     * Permanently delete an NFC tag.
     */
    public function forceDelete(string $id): RedirectResponse
    {
        $nfcTag = NfcTag::onlyTrashed()->findOrFail($id);

        // Prevent permanent deletion if tag is assigned to a patient
        if ($nfcTag->patient_id) {
            return redirect()
                ->back()
                ->with('error', 'Cannot permanently delete NFC tag that is assigned to a patient. Please unassign the tag first.');
        }

        $nfcTag->forceDelete();

        return redirect()
            ->route('admin.nfc-tags.trashed')
            ->with('success', 'NFC tag permanently deleted.');
    }

    /**
     * Generate a unique NFC tag UID.
     */
    private function generateUniqueTagUid(): string
    {
        do {
            $uid = 'NFC-'.strtoupper(Str::random(12));
        } while (NfcTag::where('tag_uid', $uid)->exists());

        return $uid;
    }

    // ========================================
    // API Methods for Node.js NFC Tools
    // ========================================

    /**
     * API: List NFC tags (for fetching unassigned tags).
     */
    public function apiIndex(Request $request)
    {
        $query = NfcTag::query()->with(['patient']);

        // Filter by status
        if ($request->input('status') === 'unassigned') {
            $query->whereNull('patient_id');
        } elseif ($request->input('status') === 'assigned') {
            $query->whereNotNull('patient_id');
        }

        $tags = $query->latest()->limit(50)->get();

        return response()->json([
            'data' => $tags,
            'count' => $tags->count(),
        ]);
    }

    /**
     * API: Get tag by UID (for scanning).
     */
    public function apiShow(string $uid)
    {
        $tag = NfcTag::with(['patient'])->where('tag_uid', $uid)->firstOrFail();

        return response()->json($tag);
    }

    /**
     * API: Create new tag.
     */
    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'tag_uid' => ['nullable', 'string', 'unique:nfc_tags,tag_uid'],
            'patient_id' => ['nullable', 'exists:patients,id'],
            'is_active' => ['boolean'],
        ]);

        if (empty($validated['tag_uid'])) {
            $validated['tag_uid'] = $this->generateUniqueTagUid();
        }

        $tag = NfcTag::create($validated);

        return response()->json($tag->load('patient'), 201);
    }

    /**
     * API: Log NFC tag scan.
     */
    public function apiScan(Request $request, string $uid)
    {
        $tag = NfcTag::with(['patient'])->where('tag_uid', $uid)->firstOrFail();

        $tag->update([
            'last_scanned_at' => now(),
            'last_scanned_by_user_id' => $request->user()->id ?? null,
        ]);

        return response()->json([
            'message' => 'Scan logged successfully',
            'tag' => $tag,
            'scanned_at' => $tag->last_scanned_at,
        ]);
    }

    /**
     * Handle NFC tag scan from WebSocket (browser-based scanning).
     *
     * Flow:
     * 1. WebSocket server reads tag UID and sends to browser
     * 2. Browser POSTs UID to this endpoint
     * 3. Create or update NfcTag record
     * 4. Optionally assign to patient if patient_id provided
     */
    public function scanFromSocket(\App\Http\Requests\ScanNfcTagRequest $request): \Illuminate\Http\JsonResponse
    {
        $uid = $request->input('uid');
        $patientId = $request->input('patient_id');

        // Find existing tag or create new unassigned tag
        $tag = NfcTag::firstOrCreate(
            ['tag_uid' => $uid],
            ['is_active' => true]
        );

        // Update last scanned info
        $tag->last_scanned_at = now();
        $tag->last_scanned_by = $request->user()->id;
        $tag->save();

        // Optional assignment: only if patient provided
        if ($patientId) {
            // Check if patient already has another tag
            $existingTag = NfcTag::where('patient_id', $patientId)
                ->where('id', '!=', $tag->id)
                ->first();

            if ($existingTag) {
                return response()->json([
                    'success' => false,
                    'message' => "Patient already has NFC tag: {$existingTag->tag_uid}. Please unassign it first.",
                    'tag' => $tag->load('patient'),
                ], 422);
            }

            $tag->patient_id = $patientId;
            $tag->save();
        }

        return response()->json([
            'success' => true,
            'message' => $patientId
                ? 'Tag scanned and assigned to patient successfully.'
                : 'Tag scanned and recorded successfully.',
            'tag' => $tag->load('patient'),
        ]);
    }
}
