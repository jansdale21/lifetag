@extends('layouts.parent')

@section('title', 'Appointment Details')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('parent.appointments.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Appointments
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Appointment Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <!-- Status Badge -->
        <div class="mb-6">
            <x-appointment-status-badge :status="$appointment->status" />
        </div>

        <!-- Appointment Information -->
        <div class="space-y-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Patient</h3>
                <p class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                </p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Appointment Date & Time</h3>
                <p class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ $appointment->appointment_date->format('l, F d, Y') }}
                    @if($appointment->appointmentSlot)
                        at {{ \Carbon\Carbon::parse($appointment->appointmentSlot->start_time)->format('g:i A') }}
                        - {{ \Carbon\Carbon::parse($appointment->appointmentSlot->end_time)->format('g:i A') }}
                    @endif
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ $appointment->appointment_date->diffForHumans() }}
                </p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Reason for Appointment</h3>
                <p class="text-base text-gray-900 dark:text-white">{{ $appointment->reason }}</p>
            </div>

            @if($appointment->notes)
            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Notes</h3>
                <p class="text-base text-gray-900 dark:text-white">{{ $appointment->notes }}</p>
            </div>
            @endif

            @if($appointment->cancellation_reason)
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                <h3 class="text-sm font-medium text-red-800 dark:text-red-300 mb-2">Cancellation Reason</h3>
                <p class="text-sm text-red-700 dark:text-red-400">{{ $appointment->cancellation_reason }}</p>
            </div>
            @endif
        </div>

        @if($appointment->status === 'pending')
        <div class="mt-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-yellow-600 dark:text-yellow-400 mt-0.5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-sm text-yellow-800 dark:text-yellow-300">
                    <p class="font-medium">Awaiting Approval</p>
                    <p class="mt-1">Your appointment request is pending. You will be notified once it's approved by the administrator.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Action Buttons -->
        <div class="mt-6 flex justify-end">
            <x-cancel-appointment-button :appointment="$appointment" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Cancel Appointment
            </x-cancel-appointment-button>
        </div>
    </div>
</div>
@endsection
