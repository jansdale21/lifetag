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
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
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
                                    <a href="{{ route('admin.appointments.show', $appointment) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        View
                                    </a>
                                    <a href="{{ route('admin.appointments.edit', $appointment) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        Edit
                                    </a>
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
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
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
            <div class="text-sm font-medium text-blue-600 dark:text-blue-400">Approved</div>
            <div class="mt-1 text-2xl font-semibold text-blue-900 dark:text-blue-300">
                {{ \App\Models\Appointment::where('status', 'approved')->count() }}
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


@push('scripts')
@endpush

@endsection
