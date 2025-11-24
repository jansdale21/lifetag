<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\NfcTag;
use App\Models\Patient;
use App\Models\PatientParentLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ChildController extends Controller
{
    /**
     * Display parent's children
     */
    public function index()
    {
        $user = Auth::user();

        $children = Patient::whereHas('parentLinks', function ($query) use ($user) {
            $query->where('parent_user_id', $user->id);
        })
            ->with(['parentLinks' => function ($query) use ($user) {
                $query->where('parent_user_id', $user->id);
            }, 'nfcTag'])
            ->get();

        return view('parent.children.index', compact('children'));
    }

    /**
     * Show form to register new child
     */
    public function create()
    {
        // Check rate limit: max 3 children per day
        $user = Auth::user();
        $cacheKey = "child_registration_count_{$user->id}_".now()->format('Y-m-d');
        $count = Cache::get($cacheKey, 0);

        if ($count >= 3) {
            return redirect()->route('parent.children.index')
                ->with('error', 'You have reached the maximum number of child registrations for today (3). Please try again tomorrow or contact admin for assistance.');
        }

        return view('parent.children.create');
    }

    /**
     * Store new child (Flow 2)
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Check rate limit
        $cacheKey = "child_registration_count_{$user->id}_".now()->format('Y-m-d');
        $count = Cache::get($cacheKey, 0);

        if ($count >= 3) {
            return back()->with('error', 'Daily limit reached. Maximum 3 child registrations per day.');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'allergies' => 'nullable|string|max:500',
            'mother_name' => 'nullable|string|max:255',
            'mother_contact_number' => 'nullable|string|max:20',
            'father_name' => 'nullable|string|max:255',
            'father_contact_number' => 'nullable|string|max:20',
        ]);

        // Check for duplicate - if child exists, redirect to link them instead
        $existingPatient = Patient::where('first_name', $validated['first_name'])
            ->where('last_name', $validated['last_name'])
            ->where('date_of_birth', $validated['date_of_birth'])
            ->first();

        if ($existingPatient) {
            // Check if already linked to this parent
            $alreadyLinked = PatientParentLink::where('patient_id', $existingPatient->id)
                ->where('parent_user_id', $user->id)
                ->exists();

            if ($alreadyLinked) {
                return redirect()->route('parent.children.index')
                    ->with('error', 'This child is already linked to your account.');
            }

            // Child exists but not linked - redirect to OTP verification
            if (! $existingPatient->parent_email) {
                // No email on record - need admin help
                return back()->withInput()->withErrors([
                    'first_name' => 'A child with this name and birthdate exists in our records but has no guardian email. Please contact the clinic to link this child to your account.',
                ]);
            }

            // Send OTP to existing parent email for verification
            return redirect()->route('parent.children.request-link-otp', $existingPatient->id)
                ->with('info', 'We found an existing patient record. We\'ll send a verification code to the email on file to confirm you\'re the parent.');
        }

        // Create patient record
        $patient = Patient::create(array_merge($validated, [
            'parent_email' => $user->email,
            'parent_created' => true,
            'pending_admin_review' => true,
            'created_via_appointment' => false,
            'nfc_optional' => true, // Will get tag later at clinic
        ]));

        // Auto-link to parent with pending status
        PatientParentLink::create([
            'patient_id' => $patient->id,
            'parent_user_id' => $user->id,
            'verification_status' => 'pending',
            'verification_method' => 'parent_self_registration',
            'linked_at' => now(),
        ]);

        // Increment rate limit counter
        Cache::put($cacheKey, $count + 1, now()->endOfDay());

        return redirect()->route('parent.children.index')
            ->with('success', 'Child registered successfully! Your child will appear as "Pending Admin Review" until verified by clinic staff. You can still book appointments.');
    }

    /**
     * Show NFC tag search form (Flow 1)
     */
    public function linkSearch()
    {
        return view('parent.children.link-search');
    }

    /**
     * Search for child by NFC tag UID
     */
    public function searchByTag(Request $request)
    {
        $validated = $request->validate([
            'tag_uid' => 'required|string',
        ]);

        $tag = NfcTag::where('tag_uid', $validated['tag_uid'])->first();

        if (! $tag || ! $tag->patient_id) {
            return back()->withErrors([
                'tag_uid' => 'No patient found with this NFC tag. Please check the UID or contact the clinic.',
            ]);
        }

        $patient = Patient::with('nfcTag')->find($tag->patient_id);

        if (! $patient) {
            return back()->withErrors([
                'tag_uid' => 'Patient record not found.',
            ]);
        }

        // Debug: Check if parent_email exists
        Log::info('Patient Data:', [
            'id' => $patient->id,
            'name' => $patient->first_name.' '.$patient->last_name,
            'parent_email' => $patient->parent_email,
            'all_attributes' => $patient->getAttributes(),
        ]);

        // Check if already linked
        $user = Auth::user();
        $existingLink = PatientParentLink::where('patient_id', $patient->id)
            ->where('parent_user_id', $user->id)
            ->first();

        if ($existingLink) {
            return redirect()->route('parent.children.index')
                ->with('info', 'This child is already linked to your account.');
        }

        return view('parent.children.confirm-link', compact('patient'));
    }

    /**
     * Request OTP to link child
     */
    public function requestLinkOtp(Request $request, Patient $patient)
    {
        $user = Auth::user();

        // Check if patient has parent email
        if (! $patient->parent_email) {
            return back()->withErrors([
                'error' => 'This patient does not have a guardian email on file. Please contact the clinic to update the records.',
            ]);
        }

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);
        $cacheKey = "link_otp_{$user->id}_{$patient->id}";

        // Store OTP for 10 minutes
        Cache::put($cacheKey, $otp, now()->addMinutes(10));

        // Send OTP to parent email
        Mail::raw("Your OTP to link {$patient->first_name} {$patient->last_name} is: {$otp}\n\nThis code expires in 10 minutes.", function ($message) use ($patient) {
            $message->to($patient->parent_email)
                ->subject('LifeTag - Child Linking Verification');
        });

        return redirect()->route('parent.children.verify-otp', $patient->id)
            ->with('success', "OTP sent to {$patient->parent_email}. Please check your email.");
    }

    /**
     * Show OTP verification form
     */
    public function showVerifyOtp(Patient $patient)
    {
        return view('parent.children.verify-otp', compact('patient'));
    }

    /**
     * Verify OTP and link child
     */
    public function verifyOtp(Request $request, Patient $patient)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $cacheKey = "link_otp_{$user->id}_{$patient->id}";
        $storedOtp = Cache::get($cacheKey);

        if (! $storedOtp || $storedOtp != $validated['otp']) {
            return back()->withErrors([
                'otp' => 'Invalid or expired OTP. Please request a new one.',
            ]);
        }

        // Check if child is already linked to another parent
        $existingParentLink = PatientParentLink::where('patient_id', $patient->id)
            ->where('verification_status', 'verified')
            ->first();

        if ($existingParentLink && $existingParentLink->parent_user_id !== $user->id) {
            Cache::forget($cacheKey);

            return back()->withErrors([
                'otp' => 'This child is already linked to another parent account. Please contact the clinic administrator or doctor for assistance.',
            ]);
        }

        // Check if link already exists with current user
        $existingLink = PatientParentLink::withTrashed()
            ->where('patient_id', $patient->id)
            ->where('parent_user_id', $user->id)
            ->first();

        if ($existingLink) {
            if ($existingLink->trashed()) {
                // Restore soft-deleted link
                $existingLink->restore();
                $existingLink->update([
                    'verification_status' => 'verified',
                    'verification_method' => 'otp_email',
                    'verified_at' => now(),
                ]);
            } else {
                // Link already exists and is active
                Cache::forget($cacheKey);

                return redirect()->route('parent.children.index')
                    ->with('info', "{$patient->first_name} {$patient->last_name} is already linked to your account.");
            }
        } else {
            // Create new verified link
            PatientParentLink::create([
                'patient_id' => $patient->id,
                'parent_user_id' => $user->id,
                'verification_status' => 'verified',
                'verification_method' => 'otp_email',
                'verified_at' => now(),
            ]);
        }

        // Clear OTP
        Cache::forget($cacheKey);

        return redirect()->route('parent.children.index')
            ->with('success', "Successfully linked {$patient->first_name} {$patient->last_name} to your account!");
    }
}
