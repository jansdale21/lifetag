<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UnavailableDate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnavailableDateController extends Controller
{
    /**
     * Display a listing of unavailable dates
     */
    public function index()
    {
        $unavailableDates = UnavailableDate::with('creator')
            ->orderBy('unavailable_date', 'desc')
            ->paginate(20);

        return view('admin.unavailable-dates.index', compact('unavailableDates'));
    }

    /**
     * Show the form for creating a new unavailable date
     */
    public function create()
    {
        return view('admin.unavailable-dates.create');
    }

    /**
     * Store a newly created unavailable date
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'unavailable_date' => 'required|date|after_or_equal:today',
            'type' => 'required|in:full_day,time_slot',
            'start_time' => 'nullable|required_if:type,time_slot|date_format:H:i',
            'end_time' => 'nullable|required_if:type,time_slot|date_format:H:i|after:start_time',
            'reason' => 'nullable|string|max:255',
        ]);

        UnavailableDate::create([
            ...$validated,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.unavailable-dates.index')
            ->with('success', 'Unavailable date/time added successfully.');
    }

    /**
     * Display the specified unavailable date
     */
    public function show(UnavailableDate $unavailableDate)
    {
        $unavailableDate->load('creator');

        return view('admin.unavailable-dates.show', compact('unavailableDate'));
    }

    /**
     * Show the form for editing an unavailable date
     */
    public function edit(UnavailableDate $unavailableDate)
    {
        return view('admin.unavailable-dates.edit', compact('unavailableDate'));
    }

    /**
     * Update the specified unavailable date
     */
    public function update(Request $request, UnavailableDate $unavailableDate)
    {
        $validated = $request->validate([
            'unavailable_date' => 'required|date',
            'type' => 'required|in:full_day,time_slot',
            'start_time' => 'nullable|required_if:type,time_slot|date_format:H:i',
            'end_time' => 'nullable|required_if:type,time_slot|date_format:H:i|after:start_time',
            'reason' => 'nullable|string|max:255',
        ]);

        $unavailableDate->update($validated);

        return redirect()->route('admin.unavailable-dates.index')
            ->with('success', 'Unavailable date/time updated successfully.');
    }

    /**
     * Remove the specified unavailable date
     */
    public function destroy(UnavailableDate $unavailableDate)
    {
        $unavailableDate->delete();

        return redirect()->route('admin.unavailable-dates.index')
            ->with('success', 'Unavailable date/time removed successfully.');
    }
}
