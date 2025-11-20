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
                    <label for="start_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Start Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="start_time" id="start_time" 
                        value="{{ old('start_time', $unavailableDate->start_time) }}"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('start_time') border-red-500 @enderror">
                    @error('start_time')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        End Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="end_time" id="end_time" 
                        value="{{ old('end_time', $unavailableDate->end_time) }}"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('end_time') border-red-500 @enderror">
                    @error('end_time')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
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
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    
    typeSelect.addEventListener('change', function() {
        if (this.value === 'time_slot') {
            timeSlotFields.classList.remove('hidden');
            startTimeInput.required = true;
            endTimeInput.required = true;
        } else {
            timeSlotFields.classList.add('hidden');
            startTimeInput.required = false;
            endTimeInput.required = false;
            startTimeInput.value = '';
            endTimeInput.value = '';
        }
    });
    
    // Trigger on page load if type is already selected
    if (typeSelect.value === 'time_slot') {
        typeSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection
