@extends('layouts.admin')

@section('title', 'Deleted Patients')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Deleted Patients</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Restore or permanently delete patient records
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.patients.index')">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Patients
        </x-button>
    </div>

    <!-- Search -->
    <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <form method="GET" action="{{ route('admin.patients.trashed') }}" class="flex gap-4">
            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    placeholder="Search deleted patients..."
                    value="{{ request('search') }}"
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
            </div>
            <x-button type="submit">
                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Search
            </x-button>
            <x-button variant="secondary" :href="route('admin.patients.trashed')">
                Clear
            </x-button>
        </form>
    </div>

    <!-- Trashed Patients Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Patient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Date of Birth</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Deleted At</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($patients as $patient)
                        <tr class="bg-red-50 hover:bg-red-100 dark:bg-red-900/10 dark:hover:bg-red-900/20">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <svg class="size-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white">
                                            {{ $patient->first_name }} {{ $patient->last_name }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $patient->date_of_birth->format('M d, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                <div>{{ $patient->contact_number ?? 'N/A' }}</div>
                                @if($patient->email)
                                    <div class="text-xs text-gray-400">{{ $patient->email }}</div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $patient->deleted_at->diffForHumans() }}
                                <div class="text-xs text-gray-400">{{ $patient->deleted_at->format('M d, Y H:i') }}</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.patients.restore', $patient->id) }}">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300">
                                            Restore
                                        </button>
                                    </form>
                                    <form id="force-delete-patient-{{ $patient->id }}" method="POST" action="{{ route('admin.patients.force-delete', $patient->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="showConfirmModal('force-delete-patient-{{ $patient->id }}', 'Permanently delete {{ $patient->first_name }} {{ $patient->last_name }}?', 'This action cannot be undone! All patient data will be lost forever.', 'red')" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            Delete Forever
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <p class="mt-4 text-lg font-semibold">Trash is empty</p>
                                <p class="mt-2">No deleted patients found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($patients->hasPages())
            <div class="border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                {{ $patients->links() }}
            </div>
        @endif
    </div>

    <!-- Warning Notice -->
    @if($patients->count() > 0)
        <div class="rounded-lg border-l-4 border-yellow-400 bg-yellow-50 p-4 dark:bg-yellow-900/20">
            <div class="flex">
                <div class="shrink-0">
                    <svg class="size-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Important Notice</h3>
                    <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                        <p>"Delete Forever" will permanently remove the patient and all related records (appointments, medical records, NFC tags). This action cannot be undone.</p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>


@push('scripts')
@endpush

@endsection
