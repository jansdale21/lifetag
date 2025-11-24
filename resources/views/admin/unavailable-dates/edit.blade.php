@extends('layouts.admin')

@section('title', 'Edit Unavailable Date')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('admin.unavailable-dates.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Unavailable Dates
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Unavailable Date</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Update unavailable date or time slot</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form action="{{ route('admin.unavailable-dates.update', $unavailableDate) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Date -->
            <div class="mb-6">
                <label for="unavailable_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="unavailable_date" id="unavailable_date" 
                    value="{{ old('unavailable_date', $unavailableDate->unavailable_date) }}" 
                    min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('unavailable_date') border-red-500 @enderror">
                @error('unavailable_date')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Type -->
            <div class="mb-6">
                <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Unavailability Type <span class="text-red-500">*</span>
                </label>
                <select name="type" id="type" required
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('type') border-red-500 @enderror">
                    <option value="">Select type</option>
                    <option value="full_day" {{ old('type', $unavailableDate->type) === 'full_day' ? 'selected' : '' }}>Full Day (All day closed)</option>
                    <option value="time_slot" {{ old('type', $unavailableDate->type) === 'time_slot' ? 'selected' : '' }}>Time Slot (Specific hours)</option>
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Time Slot Fields -->
            <div id="timeSlotFields" class="{{ old('type', $unavailableDate->type) === 'time_slot' ? '' : 'hidden' }} space-y-6 mb-6">
                <div>
                    <label for="appointment_slot_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Select Time Slot to Block <span class="text-red-500">*</span>
                    </label>
                    <div id="selectedDayLabel" class="mb-2 text-sm font-medium text-blue-600 dark:text-blue-400 hidden"></div>
                    <select name="appointment_slot_id" id="appointment_slot_id"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('appointment_slot_id') border-red-500 @enderror">
                        <option value="">Select a time slot</option>
                        @foreach($slots as $slot)
                            <option value="{{ $slot->id }}" data-day="{{ strtolower($slot->day_of_week) }}" data-day-display="{{ ucfirst($slot->day_of_week) }}"
                                {{ old('appointment_slot_id', $unavailableDate->appointment_slot_id) == $slot->id ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }} - 
                                {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                            </option>
                        @endforeach
                    </select>
                    @error('appointment_slot_id')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">This will block the selected time slot for the chosen date</p>
                </div>
            </div>

            <!-- Reason -->
            <div class="mb-6">
                <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Reason <span class="text-red-500">*</span>
                </label>
                <textarea name="reason" id="reason" rows="3" required
                    placeholder="e.g., Public Holiday, Staff Training, Equipment Maintenance..."
                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('reason') border-red-500 @enderror">{{ old('reason', $unavailableDate->reason) }}</textarea>
                @error('reason')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Info Box -->
            <div class="mb-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 mt-0.5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm text-blue-800 dark:text-blue-300">
                        <p class="font-medium mb-1">Note:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>Full Day:</strong> Blocks entire day - no appointments can be scheduled</li>
                            <li><strong>Time Slot:</strong> Blocks specific hours - appointments outside these hours are allowed</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    Update Unavailable Date
                </button>
                <a href="{{ route('admin.unavailable-dates.index') }}" class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-medium rounded-lg text-center transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const timeSlotFields = document.getElementById('timeSlotFields');
    const dateInput = document.getElementById('unavailable_date');
    const slotSelect = document.getElementById('appointment_slot_id');
    const dayLabel = document.getElementById('selectedDayLabel');
    const allSlotOptions = Array.from(slotSelect.options);
    
    function filterSlotsByDate() {
        if (!dateInput.value) {
            dayLabel.classList.add('hidden');
            return;
        }
        
        // Get day of week from selected date
        const selectedDate = new Date(dateInput.value + 'T00:00:00');
        const dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        const selectedDay = dayNames[selectedDate.getDay()];
        const displayDay = selectedDay.charAt(0).toUpperCase() + selectedDay.slice(1);
        
        // Show day label
        dayLabel.textContent = 'Time slots for ' + displayDay + ':';
        dayLabel.classList.remove('hidden');
        
        // Get currently selected value
        const currentValue = slotSelect.value;
        
        // Clear and rebuild options
        slotSelect.innerHTML = '<option value="">Select a time slot</option>';
        
        let hasMatchingSlots = false;
        allSlotOptions.forEach(option => {
            if (option.value && option.dataset.day === selectedDay) {
                const newOption = option.cloneNode(true);
                slotSelect.appendChild(newOption);
                hasMatchingSlots = true;
            }
        });
        
        // Restore selection if it matches the day
        if (currentValue) {
            const matchingOption = Array.from(slotSelect.options).find(opt => opt.value === currentValue);
            if (matchingOption) {
                slotSelect.value = currentValue;
            }
        }
        
        // Show message if no slots available
        if (!hasMatchingSlots) {
            const noSlotsOption = document.createElement('option');
            noSlotsOption.disabled = true;
            noSlotsOption.textContent = 'No time slots available for ' + displayDay;
            slotSelect.appendChild(noSlotsOption);
        }
    }
    
    typeSelect.addEventListener('change', function() {
        if (this.value === 'time_slot') {
            timeSlotFields.classList.remove('hidden');
            filterSlotsByDate();
        } else {
            timeSlotFields.classList.add('hidden');
        }
    });
    
    // Filter slots when date changes
    dateInput.addEventListener('change', function() {
        if (typeSelect.value === 'time_slot') {
            filterSlotsByDate();
        }
    });
    
    // Trigger on page load if type is already selected
    if (typeSelect.value === 'time_slot') {
        filterSlotsByDate();
    }
});
</script>
@endsection
