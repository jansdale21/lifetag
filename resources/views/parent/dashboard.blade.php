@extends('layouts.parent')

@section('title', 'Parent Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Welcome, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Manage your children's health records and appointments</p>
</div>

<!-- Children Overview -->
<div class="mb-8">
    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">My Children</h2>
    @if($children->isEmpty())
        <div class="rounded-lg border border-gray-200 bg-white pt-16 pb-12 px-12 text-center dark:border-gray-700 dark:bg-gray-800">
            <svg class="mx-auto size-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No children linked</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Contact the clinic to link your children's accounts</p>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($children as $child)
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $child->first_name }} {{ $child->last_name }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $child->date_of_birth->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Age: {{ $child->date_of_birth->age }} years</p>
                        </div>
                        <div class="rounded-full bg-blue-100 p-2 dark:bg-blue-900/20">
                            <svg class="size-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>

                    @if($child->nfcTag)
                        <div class="mt-4 flex items-center gap-2 text-sm text-green-600 dark:text-green-400">
                            <svg class="size-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>NFC Tag Assigned</span>
                        </div>
                    @endif

                    @if($child->appointments->isNotEmpty())
                        <div class="mt-4 border-t border-gray-200 pt-4 dark:border-gray-700">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Next Appointment:</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $child->appointments->first()->appointment_date->format('M d, Y @ h:i A') }}</p>
                        </div>
                    @endif

                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('parent.patients.show', $child) }}" class="flex-1 rounded-lg bg-blue-600 px-3 py-2 text-center text-sm text-white transition hover:bg-blue-700">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Upcoming Appointments -->
<div class="mb-8">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Upcoming Appointments</h2>
        <a href="{{ route('parent.appointments.index') }}" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
            View All
        </a>
    </div>

    @if($upcomingAppointments->isEmpty())
        <div class="rounded-lg border border-gray-200 bg-white pt-16 pb-12 px-12 text-center dark:border-gray-700 dark:bg-gray-800">
            <svg class="mx-auto size-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No upcoming appointments</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-8">You don't have any scheduled appointments</p>
            <div class="mb-4">
                <a href="{{ route('parent.appointments.create') }}" class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                    <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Book Appointment
                </a>
            </div>
        </div>
    @else
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Child</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Date & Time</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Doctor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($upcomingAppointments as $appointment)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">{{ $appointment->appointment_date->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $appointment->appointment_date->format('h:i A') }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $appointment->doctor->name ?? 'Not assigned' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-appointment-status-badge :status="$appointment->status" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Recent Vaccinations -->
<div class="mt-8">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Vaccinations</h2>
    </div>

    @if($recentVaccinations->isEmpty())
        <div class="rounded-lg border border-gray-200 bg-white pt-16 pb-12 px-12 text-center dark:border-gray-700 dark:bg-gray-800">
            <svg class="mx-auto size-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No vaccination records</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">Your children's vaccination history will appear here</p>
        </div>
    @else
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Child</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Vaccine</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Date Administered</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Next Due</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($recentVaccinations as $vaccination)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $vaccination->patient->first_name }} {{ $vaccination->patient->last_name }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-white">
                                {{ $vaccination->vaccine_name }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $vaccination->administered_date->format('M d, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $vaccination->next_due_date?->format('M d, Y') ?? 'N/A' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Recent Activity -->
<div class="mt-8 bg-white dark:bg-gray-800 rounded-lg shadow">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h2>
    </div>
    <div class="p-6">
        <p class="text-sm text-gray-500 dark:text-gray-400">No recent activity</p>
    </div>
</div>
@endsection
