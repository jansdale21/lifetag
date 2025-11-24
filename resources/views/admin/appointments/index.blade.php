@extends('layouts.admin')

@section('title', 'Appointment Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Appointment Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Manage patient appointments, schedule, and status updates
            </p>
        </div>
        <div class="flex gap-2">
            <x-button variant="danger" onclick="showBulkCancelModal()" type="button">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Bulk Cancel
            </x-button>
            <x-button variant="secondary" :href="route('admin.appointments.trashed')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Trash
            </x-button>
            <x-button :href="route('admin.appointments.create')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                New Appointment
            </x-button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <form method="GET" action="{{ route('admin.appointments.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <!-- Search -->
                <x-form.input
                    name="search"
                    label="Search"
                    placeholder="Patient name, reason..."
                    :value="request('search')"
                />

                <!-- Status Filter -->
                <x-form.input
                    name="status"
                    label="Status"
                    type="select"
                >
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="checked_in" {{ request('status') === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                    <option value="in_consultation" {{ request('status') === 'in_consultation' ? 'selected' : '' }}>In Consultation</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </x-form.input>

                <!-- Date From -->
                <x-form.input
                    name="date_from"
                    label="From Date"
                    type="date"
                    :value="request('date_from')"
                />

                <!-- Date To -->
                <x-form.input
                    name="date_to"
                    label="To Date"
                    type="date"
                    :value="request('date_to')"
                />
            </div>

            <div class="flex flex-wrap gap-2">
                <x-button type="submit">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search
                </x-button>
                <x-button variant="secondary" :href="route('admin.appointments.index')">
                    Clear Filters
                </x-button>
            </div>
        </form>
    </div>

    <!-- Appointments Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left">
                            <input type="checkbox" onclick="toggleAllAppointments(this)" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Patient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Reason</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-4">
                                @if($appointment->status !== 'cancelled' && $appointment->status !== 'completed')
                                <input type="checkbox" name="appointment_ids[]" value="{{ $appointment->id }}" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="font-medium text-gray-900 dark:text-white">
                                    {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                                </div>
                                @if($appointment->parent)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        Parent: {{ $appointment->parent->name }}
                                    </div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                <div>{{ $appointment->appointment_date->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $appointment->appointment_date->format('h:i A') }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                <div class="max-w-xs truncate">{{ $appointment->reason }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-appointment-status-badge :status="$appointment->status" />
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    @if($appointment->status === 'pending')
                                    <form id="approve-appointment-{{ $appointment->id }}" method="POST" action="{{ route('admin.appointments.approve', $appointment) }}" class="inline">
                                        @csrf
                                        <button type="button" onclick="showConfirmModal('approve-appointment-{{ $appointment->id }}', 'Approve this appointment?', 'The appointment will be confirmed and the patient will be notified.', 'green')" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 font-medium">
                                            Approve
                                        </button>
                                    </form>
                                    @endif
                                    <a href="{{ route('admin.appointments.show', $appointment) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        View
                                    </a>
                                    @if($appointment->status !== 'cancelled' && $appointment->status !== 'completed')
                                    <a href="{{ route('admin.appointments.edit', $appointment) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        Edit
                                    </a>
                                    <button type="button" onclick="showCancelModal({{ $appointment->id }})" class="text-orange-600 hover:text-orange-900 dark:text-orange-400 dark:hover:text-orange-300">
                                        Cancel
                                    </button>
                                    @endif
                                    <form id="delete-appointment-{{ $appointment->id }}" method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="showConfirmModal('delete-appointment-{{ $appointment->id }}', 'Delete this appointment?', 'This appointment will be moved to trash and can be restored later.', 'red')" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="mt-4 text-lg font-semibold">No appointments found</p>
                                <p class="mt-2">Get started by creating a new appointment.</p>
                                <div class="mt-6">
                                    <x-button :href="route('admin.appointments.create')">
                                        Create Appointment
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($appointments->hasPages())
            <div class="border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Appointments</div>
            <div class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">{{ $appointments->total() }}</div>
        </div>
        <div class="rounded-lg bg-yellow-50 p-4 shadow dark:bg-yellow-900/20">
            <div class="text-sm font-medium text-yellow-600 dark:text-yellow-400">Pending</div>
            <div class="mt-1 text-2xl font-semibold text-yellow-900 dark:text-yellow-300">
                {{ \App\Models\Appointment::where('status', 'pending')->count() }}
            </div>
        </div>
        <div class="rounded-lg bg-blue-50 p-4 shadow dark:bg-blue-900/20">
            <div class="text-sm font-medium text-blue-600 dark:text-blue-400">Confirmed</div>
            <div class="mt-1 text-2xl font-semibold text-blue-900 dark:text-blue-300">
                {{ \App\Models\Appointment::where('status', 'confirmed')->count() }}
            </div>
        </div>
        <div class="rounded-lg bg-green-50 p-4 shadow dark:bg-green-900/20">
            <div class="text-sm font-medium text-green-600 dark:text-green-400">Completed</div>
            <div class="mt-1 text-2xl font-semibold text-green-900 dark:text-green-300">
                {{ \App\Models\Appointment::where('status', 'completed')->count() }}
            </div>
        </div>
    </div>
</div>


@include('admin.appointments._cancel_modal')

<!-- Generic Confirm Modal -->
<div id="confirm-modal" class="fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 id="confirm-modal-title" class="text-lg font-semibold text-gray-900 dark:text-white">Confirm Action</h3>
                <button type="button" onclick="closeConfirmModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <p id="confirm-modal-message" class="text-gray-700 dark:text-gray-300 mb-6">
                Are you sure you want to proceed?
            </p>
            
            <div class="flex gap-3">
                <button 
                    type="button" 
                    onclick="closeConfirmModal()"
                    class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg transition"
                >
                    Cancel
                </button>
                <button 
                    type="button"
                    id="confirm-modal-submit"
                    onclick="submitConfirmForm()"
                    class="flex-1 px-4 py-2 rounded-lg transition text-white"
                >
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentFormId = null;

    function showConfirmModal(formId, title, message, color = 'blue') {
        currentFormId = formId;
        const modal = document.getElementById('confirm-modal');
        const modalTitle = document.getElementById('confirm-modal-title');
        const modalMessage = document.getElementById('confirm-modal-message');
        const submitBtn = document.getElementById('confirm-modal-submit');
        
        modalTitle.textContent = title;
        modalMessage.textContent = message;
        
        // Set button color based on action type
        submitBtn.className = `flex-1 px-4 py-2 rounded-lg transition text-white bg-${color}-600 hover:bg-${color}-700`;
        
        modal.classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirm-modal').classList.add('hidden');
        currentFormId = null;
    }

    function submitConfirmForm() {
        if (currentFormId) {
            document.getElementById(currentFormId).submit();
        }
        closeConfirmModal();
    }

    // Close modal on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeConfirmModal();
        }
    });

    // Auto-refresh appointment count every 5 seconds
    let lastCount = {{ $appointments->total() }};
    
    function checkForNewAppointments() {
        const urlParams = new URLSearchParams(window.location.search);
        const queryString = urlParams.toString();
        
        fetch(`{{ route('admin.appointments.count') }}?${queryString}`)
            .then(response => response.json())
            .then(data => {
                // Check if count changed
                if (data.total !== lastCount) {
                    // Show notification
                    showNotification(`New appointment detected! (${data.total - lastCount} new)`, 'success');
                    
                    // Reload page after 2 seconds
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                }
                lastCount = data.total;
            })
            .catch(error => console.error('Error checking appointments:', error));
    }
    
    function showNotification(message, type = 'info') {
        // Simple notification (you can replace with your toast system)
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 rounded-lg p-4 shadow-lg ${
            type === 'success' ? 'bg-green-500' : 'bg-blue-500'
        } text-white max-w-sm`;
        notification.innerHTML = `
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 4000);
    }
    
    // Poll every 5 seconds
    setInterval(checkForNewAppointments, 5000);
</script>
@endpush

@endsection
