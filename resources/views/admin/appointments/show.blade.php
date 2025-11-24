@extends('layouts.admin')

@section('title', 'Appointment Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Appointment Details</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Appointment for {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
            </p>
        </div>
        <div class="flex gap-2">
            <x-button variant="secondary" :href="route('admin.appointments.index')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Appointments
            </x-button>
            <x-button :href="route('admin.appointments.edit', $appointment)">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </x-button>
        </div>
    </div>

    <!-- Status Update Card -->
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Update Status</h2>
        <form method="POST" action="{{ route('admin.appointments.update-status', $appointment) }}" class="mt-4">
            @csrf
            @method('PATCH')
            <div class="flex items-end gap-4">
                <div class="flex-1">
                    <x-form.input
                        name="status"
                        label="Status"
                        type="select"
                        required
                    >
                        <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="checked_in" {{ $appointment->status === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                        <option value="in_consultation" {{ $appointment->status === 'in_consultation' ? 'selected' : '' }}>In Consultation</option>
                        <option value="completed" {{ $appointment->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </x-form.input>
                </div>
                <div class="flex-1" id="cancellation_reason_container" style="{{ $appointment->status === 'cancelled' ? '' : 'display:none;' }}">
                    <x-form.input
                        name="cancellation_reason"
                        label="Cancellation Reason"
                        type="textarea"
                        rows="2"
                        placeholder="Reason for cancellation..."
                        :value="$appointment->cancellation_reason ?? ''"
                    />
                </div>
                <x-button type="submit">
                    Update Status
                </x-button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Appointment Information -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Appointment Information</h2>
            <dl class="mt-4 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Appointment Date & Time</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                        {{ $appointment->appointment_date->format('l, F d, Y') }}
                        @if($appointment->appointmentSlot)
                            at {{ \Carbon\Carbon::parse($appointment->appointmentSlot->start_time)->format('g:i A') }}
                            - {{ \Carbon\Carbon::parse($appointment->appointmentSlot->end_time)->format('g:i A') }}
                        @endif
                        <br>
                        <span class="text-gray-500">({{ $appointment->appointment_date->diffForHumans() }})</span>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                    <dd class="mt-1">
                        <x-appointment-status-badge :status="$appointment->status" />
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Reason</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $appointment->reason }}</dd>
                </div>

                @if($appointment->notes)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Notes</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $appointment->notes }}</dd>
                    </div>
                @endif

                @if($appointment->cancellation_reason)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cancellation Reason</dt>
                        <dd class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $appointment->cancellation_reason }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <!-- Patient Information -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Patient Information</h2>
            <dl class="mt-4 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Patient Name</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                        <a href="{{ route('admin.patients.show', $appointment->patient) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
                            {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                        </a>
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                        {{ $appointment->patient->date_of_birth->format('F d, Y') }}
                        ({{ $appointment->patient->date_of_birth->age }} years old)
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                        {{ $appointment->patient->contact_number ?? 'N/A' }}
                    </dd>
                </div>

                @if($appointment->parent)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Parent/Guardian</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $appointment->parent->name }}<br>
                            <span class="text-gray-500">{{ $appointment->parent->email }}</span>
                        </dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>

    <!-- Delete Appointment -->
    <div class="rounded-lg border-l-4 border-red-400 bg-red-50 p-4 dark:bg-red-900/20">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Danger Zone</h3>
                <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                    Delete this appointment permanently. This action cannot be undone.
                </p>
            </div>
            <form id="delete-appointment-form" method="POST" action="{{ route('admin.appointments.destroy', $appointment) }}">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="button" onclick="showConfirmModal('delete-appointment-form', 'Delete this appointment?', 'This action cannot be undone.', 'red')">
                    Delete Appointment
                </x-button>
            </form>
        </div>
    </div>
</div>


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

@endsection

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

document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.querySelector('select[name="status"]');
    const cancellationContainer = document.getElementById('cancellation_reason_container');
    
    if (statusSelect && cancellationContainer) {
        statusSelect.addEventListener('change', function() {
            if (this.value === 'cancelled') {
                cancellationContainer.style.display = 'block';
            } else {
                cancellationContainer.style.display = 'none';
            }
        });
    }
});
</script>
@endpush
