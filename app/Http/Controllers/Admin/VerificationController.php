<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PatientParentLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    public function index()
    {
        $pendingLinks = PatientParentLink::with(['patient', 'parent'])
            ->where('verification_status', 'pending')
            ->latest()
            ->paginate(15);

        $stats = [
            'pending' => PatientParentLink::where('verification_status', 'pending')->count(),
            'verified' => PatientParentLink::where('verification_status', 'verified')->count(),
            'rejected' => PatientParentLink::where('verification_status', 'rejected')->count(),
        ];

        return view('admin.verifications.index', compact('pendingLinks', 'stats'));
    }

    public function show(PatientParentLink $link)
    {
        $link->load(['patient', 'parent', 'verifiedBy']);

        return view('admin.verifications.show', compact('link'));
    }

    public function approve(PatientParentLink $link)
    {
        $link->update([
            'verification_status' => 'verified',
            'verification_method' => 'admin_approval',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Parent-patient link verified successfully!');
    }

    public function reject(Request $request, PatientParentLink $link)
    {
        $link->update([
            'verification_status' => 'rejected',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.verifications.index')
            ->with('success', 'Parent-patient link rejected.');
    }

    public function history()
    {
        $links = PatientParentLink::with(['patient', 'parent', 'verifiedBy'])
            ->whereIn('verification_status', ['verified', 'rejected'])
            ->latest('verified_at')
            ->paginate(20);

        return view('admin.verifications.history', compact('links'));
    }
}
