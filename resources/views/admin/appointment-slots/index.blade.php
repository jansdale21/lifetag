@extends('layouts.admin')

@section('title', 'Appointment Slot Configuration')

@section('content')
<div class="space-y-6">
    <!-- Success Message -->
    @if(session('success'))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 px-4 py-3 rounded-lg">
        {{ session('error') }}
    </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Appointment Slot Configuration</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Manage clinic hours and patient capacity for each time slot
            </p>
        </div>
    </div>

    <!-- Quick Update Forms -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Update All Weekday Slots -->
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Update All Weekdays</h3>
            <form method="POST" action="{{ route('admin.appointment-slots.update-day-type') }}" class="flex items-end gap-3">
                @csrf
                <input type="hidden" name="day_type" value="weekday">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Max Capacity (Monday-Friday)
                    </label>
                    <input type="number" name="max_capacity" value="10" min="1" max="50" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <x-button type="submit">Update Weekdays</x-button>
            </form>
        </div>

        <!-- Update All Weekend Slots -->
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Update All Weekends</h3>
            <form method="POST" action="{{ route('admin.appointment-slots.update-day-type') }}" class="flex items-end gap-3">
                @csrf
                <input type="hidden" name="day_type" value="weekend">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Max Capacity (Saturday-Sunday)
                    </label>
                    <input type="number" name="max_capacity" value="10" min="1" max="50" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                </div>
                <x-button type="submit">Update Weekends</x-button>
            </form>
        </div>
    </div>

    <!-- Weekday Slots -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Weekdays (Monday - Friday)</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage time slots for weekdays</p>
                </div>
                <button onclick="showAddSlotModal('weekday')" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Weekday Slot
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Time Range</th>
                            <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Max Capacity</th>
                            <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($weekdaysRepresentative as $slot)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                {{ $slot->start_time->format('g:i A') }} - {{ $slot->end_time->format('g:i A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <form method="POST" action="{{ route('admin.appointment-slots.update-capacity', $slot) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="number" name="max_capacity" value="{{ $slot->max_capacity }}" min="1" max="50" class="w-20 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-center text-sm">
                                    <button type="submit" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-xs">Save</button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($slot->is_active)
                                    <x-badge variant="success">Active</x-badge>
                                @else
                                    <x-badge variant="default">Inactive</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3">
                                <form method="POST" action="{{ route('admin.appointment-slots.toggle', $slot) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">
                                        {{ $slot->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                                <form id="delete-slot-weekday-{{ $slot->id }}" method="POST" action="{{ route('admin.appointment-slots.destroy', $slot) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            onclick="showConfirmModal('delete-slot-weekday-{{ $slot->id }}', 'Delete this time slot?', 'This will affect all weekdays.', 'red')"
                                            class="text-red-600 hover:text-red-900 dark:text-red-400">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                No weekday slots configured
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Weekend Slots -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Weekends (Saturday - Sunday)</h2>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage time slots for weekends</p>
                </div>
                <button onclick="showAddSlotModal('weekend')" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Weekend Slot
                </button>
            </div>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Time Range</th>
                            <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Max Capacity</th>
                            <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($weekendsRepresentative as $slot)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                {{ $slot->start_time->format('g:i A') }} - {{ $slot->end_time->format('g:i A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <form method="POST" action="{{ route('admin.appointment-slots.update-capacity', $slot) }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    <input type="number" name="max_capacity" value="{{ $slot->max_capacity }}" min="1" max="50" class="w-20 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-center text-sm">
                                    <button type="submit" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-xs">Save</button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($slot->is_active)
                                    <x-badge variant="success">Active</x-badge>
                                @else
                                    <x-badge variant="default">Inactive</x-badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-3">
                                <form method="POST" action="{{ route('admin.appointment-slots.toggle', $slot) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400">
                                        {{ $slot->is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                                <form id="delete-slot-weekend-{{ $slot->id }}" method="POST" action="{{ route('admin.appointment-slots.destroy', $slot) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            onclick="showConfirmModal('delete-slot-weekend-{{ $slot->id }}', 'Delete this time slot?', 'This will affect all weekends.', 'red')"
                                            class="text-red-600 hover:text-red-900 dark:text-red-400">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                No weekend slots configured
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Info Panel -->
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1">
                <h3 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">How Appointment Slots Work</h3>
                <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-1">
                    <li>• Each time slot has a maximum patient capacity (default: 10 patients per hour)</li>
                    <li>• Parents can only book appointments in available slots (not full)</li>
                    <li>• Walk-in patients are counted toward the current time slot's capacity</li>
                    <li>• When a slot reaches capacity, staff will know not to accept more walk-ins for that hour</li>
                    <li>• Slots are automatically ordered chronologically by time</li>
                    <li>• Adding a slot will apply it to all days of that type (weekdays or weekends)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Add Slot Modal -->
<div id="addSlotModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
        <form method="POST" action="{{ route('admin.appointment-slots.store') }}" id="addSlotForm">
            @csrf
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white" id="modalTitle">Add Time Slot</h3>
                    <button type="button" onclick="closeAddSlotModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="p-6 space-y-4">
                <input type="hidden" name="day_of_week" id="day_of_week_input">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Start Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="start_time" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        End Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" name="end_time" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Max Capacity <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="max_capacity" value="10" min="1" max="50" required
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Maximum number of patients for this time slot</p>
                </div>

                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-3">
                    <p class="text-sm text-yellow-800 dark:text-yellow-300">
                        <strong>Note:</strong> This will create the same time slot for <span id="dayTypeLabel">all weekdays</span>.
                    </p>
                </div>
            </div>
            
            <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex gap-3 justify-end">
                <button type="button" onclick="closeAddSlotModal()" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                    Add Time Slot
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showAddSlotModal(dayType) {
    const modal = document.getElementById('addSlotModal');
    const dayInput = document.getElementById('day_of_week_input');
    const dayTypeLabel = document.getElementById('dayTypeLabel');
    
    // Set the day based on type - we'll use Monday for weekdays, Saturday for weekends
    // The controller will handle creating for all days of that type
    if (dayType === 'weekday') {
        dayInput.value = 'monday';
        dayTypeLabel.textContent = 'all weekdays (Mon-Fri)';
    } else {
        dayInput.value = 'saturday';
        dayTypeLabel.textContent = 'all weekends (Sat-Sun)';
    }
    
    modal.classList.remove('hidden');
}

function closeAddSlotModal() {
    const modal = document.getElementById('addSlotModal');
    modal.classList.add('hidden');
    document.getElementById('addSlotForm').reset();
}

// Close modal when clicking outside
document.getElementById('addSlotModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddSlotModal();
    }
});
</script>
@endsection
