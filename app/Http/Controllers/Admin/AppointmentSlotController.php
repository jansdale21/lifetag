<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppointmentSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentSlotController extends Controller
{
    /**
     * Display appointment slot configuration
     */
    public function index(): View
    {
        $weekdaySlots = AppointmentSlot::whereIn('day_of_week', [
            'monday', 'tuesday', 'wednesday', 'thursday', 'friday',
        ])->orderBy('start_time')->get()->groupBy('day_of_week');

        $weekendSlots = AppointmentSlot::whereIn('day_of_week', [
            'saturday', 'sunday',
        ])->orderBy('start_time')->get()->groupBy('day_of_week');

        // Get a representative day for each group
        $weekdaysRepresentative = AppointmentSlot::where('day_of_week', 'monday')
            ->orderBy('start_time')
            ->get();

        $weekendsRepresentative = AppointmentSlot::where('day_of_week', 'saturday')
            ->orderBy('start_time')
            ->get();

        return view('admin.appointment-slots.index', compact(
            'weekdaySlots',
            'weekendSlots',
            'weekdaysRepresentative',
            'weekendsRepresentative'
        ));
    }

    /**
     * Update slot capacity
     */
    public function updateCapacity(Request $request, AppointmentSlot $slot): RedirectResponse
    {
        $validated = $request->validate([
            'max_capacity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $slot->update($validated);

        return redirect()->route('admin.appointment-slots.index')
            ->with('success', 'Slot capacity updated successfully');
    }

    /**
     * Toggle slot active status
     */
    public function toggle(AppointmentSlot $slot): RedirectResponse
    {
        $slot->update(['is_active' => ! $slot->is_active]);

        $status = $slot->is_active ? 'enabled' : 'disabled';

        return redirect()->route('admin.appointment-slots.index')
            ->with('success', "Slot {$status} successfully");
    }

    /**
     * Update all slots for a day type
     */
    public function updateDayType(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'day_type' => ['required', 'in:weekday,weekend'],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $days = $validated['day_type'] === 'weekday'
            ? ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']
            : ['saturday', 'sunday'];

        AppointmentSlot::whereIn('day_of_week', $days)
            ->update(['max_capacity' => $validated['max_capacity']]);

        $dayLabel = $validated['day_type'] === 'weekday' ? 'Weekday' : 'Weekend';

        return redirect()->route('admin.appointment-slots.index')
            ->with('success', "{$dayLabel} slot capacities updated to {$validated['max_capacity']} patients");
    }

    /**
     * Create a new slot for all days of the specified type
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'day_of_week' => ['required', 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        // Determine which days to create slots for based on the input day
        $days = in_array($validated['day_of_week'], ['saturday', 'sunday'])
            ? ['saturday', 'sunday']
            : ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

        // Check if this time slot already exists for any of these days
        $existingSlot = AppointmentSlot::whereIn('day_of_week', $days)
            ->where('start_time', $validated['start_time'])
            ->where('end_time', $validated['end_time'])
            ->first();

        if ($existingSlot) {
            $dayTypeLabel = in_array($validated['day_of_week'], ['saturday', 'sunday']) ? 'weekend' : 'weekday';

            return redirect()->route('admin.appointment-slots.index')
                ->with('error', "This time slot already exists for {$dayTypeLabel}s ({$validated['start_time']} - {$validated['end_time']})");
        }

        // Create the slot for all days of the same type
        foreach ($days as $day) {
            AppointmentSlot::create([
                'day_of_week' => $day,
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'max_capacity' => $validated['max_capacity'],
                'is_active' => true,
            ]);
        }

        $dayTypeLabel = in_array($validated['day_of_week'], ['saturday', 'sunday']) ? 'weekend' : 'weekday';
        $count = count($days);

        return redirect()->route('admin.appointment-slots.index')
            ->with('success', "Created {$count} new {$dayTypeLabel} slots from {$validated['start_time']} to {$validated['end_time']}");
    }

    /**
     * Delete a slot
     */
    public function destroy(AppointmentSlot $slot): RedirectResponse
    {
        // Check if slot has any appointments
        if ($slot->appointments()->exists()) {
            return redirect()->route('admin.appointment-slots.index')
                ->with('error', 'Cannot delete slot with existing appointments');
        }

        $slot->delete();

        return redirect()->route('admin.appointment-slots.index')
            ->with('success', 'Appointment slot deleted successfully');
    }
}
