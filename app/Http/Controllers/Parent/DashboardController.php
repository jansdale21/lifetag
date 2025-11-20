<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Get all verified children linked to this parent
        $children = $user->children()
            ->wherePivot('verification_status', 'verified')
            ->with(['nfcTag', 'appointments' => function ($query) {
                $query->where('appointment_date', '>=', now())
                    ->orderBy('appointment_date', 'asc')
                    ->limit(3);
            }])
            ->get();

        // Get upcoming appointments for all children
        $upcomingAppointments = \App\Models\Appointment::whereIn('patient_id', $children->pluck('id'))
            ->where('appointment_date', '>=', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_date', 'asc')
            ->limit(5)
            ->with(['patient'])
            ->get();

        // Get recent vaccinations
        $recentVaccinations = \App\Models\Vaccination::whereIn('patient_id', $children->pluck('id'))
            ->orderBy('administered_date', 'desc')
            ->limit(5)
            ->with('patient')
            ->get();

        return view('parent.dashboard', compact('children', 'upcomingAppointments', 'recentVaccinations'));
    }
}
