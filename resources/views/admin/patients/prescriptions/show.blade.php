@extends('layouts.admin')

@section('title', 'Prescription - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <a href="{{ route('admin.patients.prescriptions.index', $patient) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 print:hidden">
        <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Prescriptions
    </a>

    <!-- Header with Action Buttons -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">💊 Prescription Details</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ $patient->first_name }} {{ $patient->last_name }}
            </p>
        </div>
        <div class="flex gap-2 print:hidden">
            <a href="{{ route('admin.prescriptions.print', $prescription) }}" 
               target="_blank"
               class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 flex items-center gap-2">
                🖨️ Print
            </a>
            <button onclick="emailPrescription()" 
                    class="rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-700 flex items-center gap-2">
                ✉️ Email
            </button>
        </div>
    </div>

    <!-- Prescription Card (Printable) -->
    <div id="prescription-card" class="rounded-lg bg-white p-8 shadow dark:bg-gray-800">
        <!-- Clinic Header -->
        <div class="border-b-2 border-blue-600 pb-4 mb-6">
            <h2 class="text-2xl font-bold text-blue-600">Medical Prescription</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400">{{ config('app.name') }}</p>
        </div>

        <!-- Patient Information -->
        <div class="mb-6 grid grid-cols-2 gap-4 rounded-lg bg-gray-50 p-4 dark:bg-gray-700">
            <div>
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Patient Name:</span>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                    {{ $patient->first_name }} {{ $patient->last_name }}
                </p>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Date of Birth:</span>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                    {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('M d, Y') }} ({{ $patient->age }})
                </p>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Date Prescribed:</span>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                    {{ \Carbon\Carbon::parse($prescription->prescribed_date)->format('M d, Y') }}
                </p>
            </div>
            <div>
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Prescribed By:</span>
                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                    {{ $prescription->prescribed_by ?? 'N/A' }}
                </p>
            </div>
        </div>

        <!-- Medication Details -->
        <div class="mb-6">
            <div class="mb-2 flex items-center gap-2">
                <span class="text-3xl">℞</span>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                    {{ $prescription->medication_name }}
                </h3>
            </div>
            
            <div class="space-y-3 rounded-lg border-2 border-gray-300 p-4 dark:border-gray-600">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Dosage:</span>
                        <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $prescription->dosage }}</p>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Frequency:</span>
                        <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $prescription->frequency }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    @if($prescription->duration)
                    <div>
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Duration:</span>
                        <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $prescription->duration }}</p>
                    </div>
                    @endif
                    @if($prescription->quantity)
                    <div>
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Quantity:</span>
                        <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $prescription->quantity }}</p>
                    </div>
                    @endif
                </div>

                @if($prescription->instructions)
                <div class="border-t pt-3 dark:border-gray-600">
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Instructions:</span>
                    <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $prescription->instructions }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Internal Notes (Print Hidden) -->
        @if($prescription->notes)
        <div class="mb-6 rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20 print:hidden">
            <span class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Internal Notes:</span>
            <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">{{ $prescription->notes }}</p>
        </div>
        @endif

        <!-- Signature Line -->
        <div class="mt-8 border-t pt-6 dark:border-gray-600">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <div class="border-b-2 border-gray-300 pb-2 dark:border-gray-600"></div>
                    <p class="mt-2 text-xs text-gray-600 dark:text-gray-400">Prescriber's Signature</p>
                </div>
                <div>
                    <p class="text-sm text-gray-700 dark:text-gray-300">Date: {{ \Carbon\Carbon::parse($prescription->prescribed_date)->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-6 border-t pt-4 text-center dark:border-gray-600">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                This prescription is valid for {{ config('app.name') }} only.
            </p>
        </div>
    </div>

    <!-- Action Buttons (Print Hidden) -->
    <div class="flex gap-3 print:hidden">
        <a href="{{ route('admin.patients.prescriptions.edit', [$patient, $prescription]) }}" 
           class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700">
            Edit Prescription
        </a>
        <a href="{{ route('admin.patients.prescriptions.index', $patient) }}" 
           class="rounded-lg bg-gray-200 px-6 py-2 text-gray-900 hover:bg-gray-300 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
            Back to List
        </a>
    </div>
</div>

@push('styles')
<style>
    @media print {
        body {
            background: white;
        }
        .dark\:bg-gray-800, .dark\:bg-gray-700 {
            background: white !important;
        }
        .dark\:text-white, .dark\:text-gray-300 {
            color: black !important;
        }
        .dark\:border-gray-600 {
            border-color: #d1d5db !important;
        }
        #prescription-card {
            box-shadow: none;
            border: 1px solid #e5e7eb;
        }
    }
</style>

<script>
function emailPrescription() {
    if (confirm('Send this prescription to the parent\'s email?')) {
        fetch('{{ route('admin.prescriptions.email', $prescription) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Prescription sent successfully!');
            } else {
                alert('Failed to send prescription: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send prescription email');
        });
    }
}
</script>
@endpush
@endsection
