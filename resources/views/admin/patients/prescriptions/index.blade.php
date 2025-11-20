@extends('layouts.admin')

@section('title', $patient->first_name . ' ' . $patient->last_name . ' - Prescriptions')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <a href="{{ route('admin.patients.show', $patient) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400">
        <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Patient
    </a>

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                💊 Prescription Records
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ $patient->first_name }} {{ $patient->last_name }}
                • {{ $patient->age }} • {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('M d, Y') }}
            </p>
        </div>
        <a href="{{ route('admin.patients.prescriptions.create', $patient) }}" 
           class="rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700">
            + New Prescription
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
            <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Prescription List -->
    @if($prescriptions->isEmpty())
        <div class="rounded-lg bg-white p-12 text-center shadow dark:bg-gray-800">
            <div class="mx-auto mb-4 h-16 w-16 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                <span class="text-3xl">💊</span>
            </div>
            <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">No prescription records</h3>
            <p class="mb-4 text-gray-600 dark:text-gray-400">Start tracking medications for this patient</p>
            <a href="{{ route('admin.patients.prescriptions.create', $patient) }}" 
               class="inline-block rounded-lg bg-blue-600 px-6 py-2 text-white transition-colors hover:bg-blue-700">
                Create First Prescription
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($prescriptions as $prescription)
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-start gap-4">
                            <div class="rounded-lg bg-blue-100 p-3 dark:bg-blue-900/30">
                                <span class="text-2xl">💊</span>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    {{ $prescription->medication_name }}
                                </h3>
                                <div class="mt-2 grid grid-cols-1 gap-2 md:grid-cols-3">
                                    <div>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Dosage:</span>
                                        <p class="text-sm text-gray-900 dark:text-gray-300">{{ $prescription->dosage }}</p>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Frequency:</span>
                                        <p class="text-sm text-gray-900 dark:text-gray-300">{{ $prescription->frequency }}</p>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Duration:</span>
                                        <p class="text-sm text-gray-900 dark:text-gray-300">{{ $prescription->duration }}</p>
                                    </div>
                                </div>
                                <div class="mt-3 grid grid-cols-1 gap-2 md:grid-cols-2">
                                    <div>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Quantity:</span>
                                        <p class="text-sm text-gray-900 dark:text-gray-300">{{ $prescription->quantity }}</p>
                                    </div>
                                    <div>
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Prescribed:</span>
                                        <p class="text-sm text-gray-900 dark:text-gray-300">
                                            {{ \Carbon\Carbon::parse($prescription->prescribed_date)->format('M d, Y') }}
                                            by {{ $prescription->prescribed_by }}
                                        </p>
                                    </div>
                                </div>
                                @if($prescription->instructions)
                                    <div class="mt-3">
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Instructions:</span>
                                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ $prescription->instructions }}</p>
                                    </div>
                                @endif
                                @if($prescription->notes)
                                    <div class="mt-2">
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Notes:</span>
                                        <p class="text-sm italic text-gray-600 dark:text-gray-400">{{ $prescription->notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="ml-4 flex flex-col gap-2">
                        <a href="{{ route('admin.patients.prescriptions.show', [$patient, $prescription]) }}" 
                           class="rounded bg-gray-100 px-3 py-1 text-sm text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600">
                            View
                        </a>
                        <a href="{{ route('admin.patients.prescriptions.edit', [$patient, $prescription]) }}" 
                           class="rounded bg-blue-100 px-3 py-1 text-sm text-blue-700 hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-300">
                            Edit
                        </a>
                        <form action="{{ route('admin.patients.prescriptions.destroy', [$patient, $prescription]) }}" 
                              method="POST" 
                              onsubmit="return confirm('Delete this prescription?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full rounded bg-red-100 px-3 py-1 text-sm text-red-700 hover:bg-red-200 dark:bg-red-900 dark:text-red-300">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($prescriptions->hasPages())
            <div class="mt-4">
                {{ $prescriptions->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
