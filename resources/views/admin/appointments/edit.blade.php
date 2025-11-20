@extends('layouts.admin')

@section('title', 'Edit Appointment')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Appointment</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Update appointment details for {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.appointments.show', $appointment)">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Appointment
        </x-button>
    </div>

    <!-- Form -->
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <form method="POST" action="{{ route('admin.appointments.update', $appointment) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.appointments._form')

            <div class="flex justify-end gap-4">
                <x-button variant="secondary" :href="route('admin.appointments.show', $appointment)">
                    Cancel
                </x-button>
                <x-button type="submit">
                    Update Appointment
                </x-button>
            </div>
        </form>
    </div>
</div>
@endsection
