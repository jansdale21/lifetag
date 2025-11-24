@extends('layouts.admin')

@section('title', 'Visit Details - ' . $patient->first_name . ' ' . $patient->last_name)

@push('head')
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
@endpush

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.patients.show', $patient) }}" class="mb-2 flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400">
                <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Patient
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Visit Details - {{ $visit->visit_date->format('F d, Y') }}
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ $patient->first_name }} {{ $patient->last_name }} - {{ ucwords(str_replace('_', ' ', $visit->visit_type)) }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.patients.visits.edit', [$patient, $visit]) }}" 
               class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
                Edit Visit
            </a>
            <button type="button" 
                    onclick="openDeleteModal({{ $visit->id }}, '{{ $visit->visit_date->format('M d, Y') }}')"
                    class="rounded-lg bg-red-600 px-4 py-2 font-medium text-white hover:bg-red-700">
                Delete Visit
            </button>
        </div>
    </div>

    <!-- Visit Information Card -->
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <div class="mb-6 flex items-center justify-between border-b border-gray-200 pb-4 dark:border-gray-700">
            <div>
                <span class="rounded-full px-3 py-1 text-sm font-medium
                    @if($visit->visit_type === 'emergency') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                    @elseif($visit->visit_type === 'vaccination') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                    @elseif($visit->visit_type === 'sick_visit') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                    @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                    @endif">
                    {{ ucwords(str_replace('_', ' ', $visit->visit_type)) }}
                </span>
            </div>
            <div class="text-right text-sm text-gray-600 dark:text-gray-400">
                <p>{{ $visit->visit_date->format('F d, Y g:i A') }}</p>
                <p class="text-xs">Created {{ $visit->created_at->diffForHumans() }}</p>
            </div>
        </div>

        <!-- Chief Complaints -->
        @if($visit->chiefComplaints && $visit->chiefComplaints->isNotEmpty())
        <div class="mb-6">
            <h3 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Chief Complaints</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($visit->chiefComplaints as $complaint)
                    <span class="inline-flex items-center rounded-lg bg-yellow-50 px-3 py-2 text-sm font-medium text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300">
                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        {{ $complaint->complaint }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Vital Signs -->
        @if($visit->vitalSigns && $visit->vitalSigns->count() > 0)
        <div class="mb-6">
            <h3 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Vital Signs</h3>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                @foreach($visit->vitalSigns as $vitalSign)
                    @if($vitalSign->temperature)
                    <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Temperature</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $vitalSign->temperature }}°C</p>
                    </div>
                    @endif
                    @if($vitalSign->weight)
                    <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Weight</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $vitalSign->weight }} kg</p>
                    </div>
                    @endif
                    @if($vitalSign->height)
                    <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Height</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $vitalSign->height }} cm</p>
                    </div>
                    @endif
                    @if($vitalSign->blood_pressure_systolic && $vitalSign->blood_pressure_diastolic)
                    <div class="rounded-lg bg-gray-50 p-3 dark:bg-gray-700/50">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Blood Pressure</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ $vitalSign->blood_pressure_systolic }}/{{ $vitalSign->blood_pressure_diastolic }}
                        </p>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        <!-- SOAP Notes -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Subjective -->
            @if($visit->subjective)
            <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
                <h4 class="mb-2 text-sm font-bold text-blue-900 dark:text-blue-300">
                    <span class="rounded bg-blue-600 px-2 py-1 text-xs text-white">S</span>
                    Subjective
                </h4>
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $visit->subjective }}</p>
            </div>
            @endif

            <!-- Objective -->
            @if($visit->objective)
            <div class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                <h4 class="mb-2 text-sm font-bold text-green-900 dark:text-green-300">
                    <span class="rounded bg-green-600 px-2 py-1 text-xs text-white">O</span>
                    Objective
                </h4>
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $visit->objective }}</p>
            </div>
            @endif

            <!-- Assessment -->
            @if($visit->assessment)
            <div class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
                <h4 class="mb-2 text-sm font-bold text-yellow-900 dark:text-yellow-300">
                    <span class="rounded bg-yellow-600 px-2 py-1 text-xs text-white">A</span>
                    Assessment
                </h4>
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $visit->assessment }}</p>
            </div>
            @endif

            <!-- Plan -->
            @if($visit->plan)
            <div class="rounded-lg bg-purple-50 p-4 dark:bg-purple-900/20">
                <h4 class="mb-2 text-sm font-bold text-purple-900 dark:text-purple-300">
                    <span class="rounded bg-purple-600 px-2 py-1 text-xs text-white">P</span>
                    Plan
                </h4>
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $visit->plan }}</p>
            </div>
            @endif
        </div>

        <!-- Diagnosis Codes -->
        @if($visit->diagnosisCodes && $visit->diagnosisCodes->isNotEmpty())
        <div class="mt-6">
            <h3 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Diagnosis Codes</h3>
            <div class="space-y-2">
                @foreach($visit->diagnosisCodes as $diagnosis)
                    <div class="flex items-start rounded-lg bg-red-50 p-3 dark:bg-red-900/20">
                        <svg class="mr-2 mt-0.5 h-5 w-5 flex-shrink-0 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <div>
                            <p class="font-medium text-red-900 dark:text-red-300">{{ $diagnosis->code }}</p>
                            <p class="text-sm text-red-800 dark:text-red-400">{{ str_replace(', unspecified', '', $diagnosis->description) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Notes -->
        @if($visit->notes)
        <div class="mt-6">
            <h3 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Additional Notes</h3>
            <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-700/50">
                <p class="text-sm text-gray-700 dark:text-gray-300">{{ $visit->notes }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Prescriptions -->
    @if($visit->prescriptions && $visit->prescriptions->isNotEmpty())
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">💊 Prescriptions</h3>
            <div class="flex gap-2">
                <a href="{{ route('admin.visits.print-prescription', $visit) }}" 
                   target="_blank"
                   class="rounded bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700 flex items-center gap-2">
                    🖨️ Print All
                </a>
                <button id="emailPrescriptionBtn" 
                        data-visit-id="{{ $visit->id }}"
                        class="rounded bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700 flex items-center gap-2">
                    ✉️ Email All
                </button>
            </div>
        </div>
        <div class="space-y-4">
            @foreach($visit->prescriptions as $prescription)
                <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                    <div class="mb-3 flex items-start justify-between">
                        <div class="flex-1">
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">
                                {{ $prescription->medication_name }}
                            </h4>
                            @if($prescription->generic_name)
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Generic: {{ $prescription->generic_name }}
                            </p>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            @if($prescription->is_custom)
                            <span class="rounded-full bg-purple-100 px-2 py-1 text-xs font-medium text-purple-800 dark:bg-purple-900/30 dark:text-purple-300">
                                Custom
                            </span>
                            @else
                            <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                Inventory
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                        <div class="rounded bg-gray-50 p-2 dark:bg-gray-700/50">
                            <p class="text-xs text-gray-600 dark:text-gray-400">Dosage</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $prescription->dosage }} {{ $prescription->dosage_form ?? '' }}
                            </p>
                        </div>
                        <div class="rounded bg-gray-50 p-2 dark:bg-gray-700/50">
                            <p class="text-xs text-gray-600 dark:text-gray-400">Frequency</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $prescription->frequency }}</p>
                        </div>
                        <div class="rounded bg-gray-50 p-2 dark:bg-gray-700/50">
                            <p class="text-xs text-gray-600 dark:text-gray-400">Duration</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $prescription->duration }}</p>
                        </div>
                        <div class="rounded bg-gray-50 p-2 dark:bg-gray-700/50">
                            <p class="text-xs text-gray-600 dark:text-gray-400">Quantity</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $prescription->quantity }}</p>
                        </div>
                    </div>

                    @if($prescription->instructions)
                    <div class="mt-3 rounded bg-blue-50 p-3 dark:bg-blue-900/20">
                        <p class="text-xs font-medium text-blue-700 dark:text-blue-400">Instructions:</p>
                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $prescription->instructions }}</p>
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Email Prescription Modal -->
    <div id="emailPrescriptionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm">
        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Send Prescriptions</h3>
            <p class="mb-6 text-gray-600 dark:text-gray-400">
                Send all prescriptions from this visit to the parent's email?
            </p>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeEmailModal()" class="rounded-lg border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
                    Cancel
                </button>
                <button type="button" onclick="confirmEmailPrescription()" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    OK
                </button>
            </div>
        </div>
    </div>

    <!-- Result Modal -->
    <div id="resultModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/50 backdrop-blur-sm">
        <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800">
            <h3 id="resultTitle" class="mb-4 text-lg font-semibold text-gray-900 dark:text-white"></h3>
            <p id="resultMessage" class="mb-6 text-gray-600 dark:text-gray-400"></p>
            <div class="flex justify-end">
                <button type="button" onclick="closeResultModal()" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                    OK
                </button>
            </div>
        </div>
    </div>

    <script>
    // Cache-bust v3: {{ now()->timestamp }}
    let currentVisitId = null;

    // Add event listener when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        const emailBtn = document.getElementById('emailPrescriptionBtn');
        if (emailBtn) {
            emailBtn.addEventListener('click', function() {
                const visitId = this.getAttribute('data-visit-id');
                console.log('Visit ID from data attribute:', visitId);
                if (!visitId) {
                    showResultModal('Error', 'Invalid visit ID. Please refresh the page and try again.');
                    return;
                }
                currentVisitId = visitId;
                document.getElementById('emailPrescriptionModal').classList.remove('hidden');
                document.getElementById('emailPrescriptionModal').classList.add('flex');
            });
        }
    });

    function closeEmailModal() {
        document.getElementById('emailPrescriptionModal').classList.add('hidden');
        document.getElementById('emailPrescriptionModal').classList.remove('flex');
        currentVisitId = null;
    }

    function confirmEmailPrescription() {
        console.log('confirmEmailPrescription called, currentVisitId:', currentVisitId);
        if (!currentVisitId) {
            showResultModal('Error', 'Visit ID not set. Please try again.');
            return;
        }

        // Save the visit ID before closing modal (which resets currentVisitId)
        const visitId = currentVisitId;
        closeEmailModal();

        console.log('Sending email to visit:', visitId);
        fetch(`/admin/visits/${visitId}/email-prescription`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(async response => {
            const contentType = response.headers.get('content-type');
            
            // If response is not JSON, it's likely an error page
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Server response:', text);
                throw new Error('A server error occurred. Please try again or contact support if the issue persists.');
            }
            
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || `Server error: ${response.status}`);
            }
            
            return data;
        })
        .then(data => {
            if (data.success) {
                showResultModal('Success', data.message);
            } else {
                showResultModal('Error', data.message || 'Failed to send prescription email. Please try again.');
            }
        })
        .catch(error => {
            console.error('Full error:', error);
            showResultModal('Error', error.message || 'Failed to send prescription email. Please try again.');
        });
    }

    function showResultModal(title, message) {
        document.getElementById('resultTitle').textContent = title;
        document.getElementById('resultMessage').textContent = message;
        document.getElementById('resultModal').classList.remove('hidden');
        document.getElementById('resultModal').classList.add('flex');
    }

    function closeResultModal() {
        document.getElementById('resultModal').classList.add('hidden');
        document.getElementById('resultModal').classList.remove('flex');
    }

    // Close modals on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEmailModal();
            closeResultModal();
        }
    });

    // Close modals when clicking outside
    document.getElementById('emailPrescriptionModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEmailModal();
        }
    });

    document.getElementById('resultModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeResultModal();
        }
    });
    </script>

    <!-- Vaccinations -->
    @if($visit->vaccinations && $visit->vaccinations->isNotEmpty())
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">💉 Vaccinations</h3>
        <div class="space-y-3">
            @foreach($visit->vaccinations as $vaccination)
                <div class="flex items-center justify-between rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $vaccination->vaccine_name }}</p>
                        @if($vaccination->batch_number)
                        <p class="text-sm text-gray-600 dark:text-gray-400">Batch: {{ $vaccination->batch_number }}</p>
                        @endif
                    </div>
                    <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<!-- Delete Visit Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6">
            <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 dark:bg-red-900/30 rounded-full mb-4">
                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white text-center mb-2">Delete Visit Record</h3>
            <p class="text-sm text-gray-600 dark:text-gray-400 text-center mb-6">
                Are you sure you want to delete the visit record from <span id="deleteDate" class="font-semibold">{{ $visit->visit_date->format('M d, Y') }}</span>? This action cannot be undone.
            </p>
            <form id="deleteForm" method="POST" action="{{ route('admin.patients.visits.destroy', [$patient, $visit]) }}">
                @csrf
                @method('DELETE')
                <div class="flex gap-3">
                    <button type="button" 
                            onclick="closeDeleteModal()"
                            class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                        Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Cache-bust: {{ now()->timestamp }}
function openDeleteModal(visitId, visitDate) {
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});

// Close modal when clicking outside
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endsection
