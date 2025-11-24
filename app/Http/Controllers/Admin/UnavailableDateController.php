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
        $slots = \App\Models\AppointmentSlot::where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.unavailable-dates.create', compact('slots'));
    }

    /**
     * Store a newly created unavailable date
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'unavailable_date' => 'required|date|after_or_equal:today',
            'type' => 'required|in:full_day,time_slot',
            'appointment_slot_ids' => 'nullable|required_if:type,time_slot|array|min:1',
            'appointment_slot_ids.*' => 'exists:appointment_slots,id',
            'reason' => 'nullable|string|max:255',
        ]);

        // If full_day, create single record
        if ($validated['type'] === 'full_day') {
            UnavailableDate::create([
                'unavailable_date' => $validated['unavailable_date'],
                'type' => $validated['type'],
                'reason' => $validated['reason'] ?? null,
                'created_by' => Auth::id(),
            ]);
            $message = 'Full day unavailability added successfully.';
        } else {
            // If time_slot type, create multiple records (one per selected slot)
            $count = 0;
            foreach ($validated['appointment_slot_ids'] as $slotId) {
                $slot = \App\Models\AppointmentSlot::find($slotId);
                if ($slot) {
                    UnavailableDate::create([
                        'unavailable_date' => $validated['unavailable_date'],
                        'type' => $validated['type'],
                        'appointment_slot_id' => $slotId,
                        'start_time' => $slot->start_time,
                        'end_time' => $slot->end_time,
                        'reason' => $validated['reason'] ?? null,
                        'created_by' => Auth::id(),
                    ]);
                    $count++;
                }
            }
            $message = $count.' time slot(s) blocked successfully.';
        }

        return redirect()->route('admin.unavailable-dates.index')
            ->with('success', $message);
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
        $slots = \App\Models\AppointmentSlot::where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('admin.unavailable-dates.edit', compact('unavailableDate', 'slots'));
    }

    /**
     * Update the specified unavailable date
     */
    public function update(Request $request, UnavailableDate $unavailableDate)
    {
        $validated = $request->validate([
            'unavailable_date' => 'required|date',
            'type' => 'required|in:full_day,time_slot',
            'appointment_slot_id' => 'nullable|required_if:type,time_slot|exists:appointment_slots,id',
            'reason' => 'nullable|string|max:255',
        ]);

        // If time_slot type, get start and end times from the slot
        if ($validated['type'] === 'time_slot' && isset($validated['appointment_slot_id'])) {
            $slot = \App\Models\AppointmentSlot::find($validated['appointment_slot_id']);
            $validated['start_time'] = $slot->start_time;
            $validated['end_time'] = $slot->end_time;
        }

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
