@extends('layouts.admin')

@section('title', 'NFC Tag Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">NFC Tag Details</h1>
            <p class="mt-1 font-mono text-sm text-gray-600 dark:text-gray-400">{{ $nfcTag->tag_uid }}</p>
        </div>
        <div class="flex gap-2">
            <x-button variant="secondary" :href="route('admin.nfc-tags.index')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to NFC Tags
            </x-button>
            <x-button :href="route('admin.nfc-tags.edit', $nfcTag)">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </x-button>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 gap-4">
        <!-- Toggle Status -->
        <form method="POST" action="{{ route('admin.nfc-tags.toggle-status', $nfcTag) }}">
            @csrf
            <button type="submit" class="w-full rounded-lg border-2 {{ $nfcTag->is_active ? 'border-red-500 bg-red-50 hover:bg-red-100 dark:border-red-400 dark:bg-red-900/20 dark:hover:bg-red-900/30' : 'border-green-500 bg-green-50 hover:bg-green-100 dark:border-green-400 dark:bg-green-900/20 dark:hover:bg-green-900/30' }} p-4 text-center transition">
                <svg class="mx-auto size-8 {{ $nfcTag->is_active ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <div class="mt-2 font-semibold {{ $nfcTag->is_active ? 'text-red-900 dark:text-red-200' : 'text-green-900 dark:text-green-200' }}">
                    {{ $nfcTag->is_active ? 'Deactivate Tag' : 'Activate Tag' }}
                </div>
                <div class="mt-1 text-xs {{ $nfcTag->is_active ? 'text-red-600 dark:text-red-300' : 'text-green-600 dark:text-green-300' }}">
                    {{ $nfcTag->is_active ? 'Prevent tag from being scanned' : 'Allow tag to be scanned' }}
                </div>
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Tag Information -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Tag Information</h2>
            <dl class="mt-4 space-y-4">
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tag UID</dt>
                    <dd class="mt-1 font-mono text-sm text-gray-900 dark:text-white">{{ $nfcTag->tag_uid }}</dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                    <dd class="mt-1">
                        <x-status-badge :active="$nfcTag->is_active" />
                    </dd>
                </div>

                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                        {{ $nfcTag->created_at->format('F d, Y @ h:i A') }}
                        <span class="text-gray-500">({{ $nfcTag->created_at->diffForHumans() }})</span>
                    </dd>
                </div>

                @if($nfcTag->last_scanned_at)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Scanned</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $nfcTag->last_scanned_at->format('F d, Y @ h:i A') }}
                            <span class="text-gray-500">({{ $nfcTag->last_scanned_at->diffForHumans() }})</span>
                        </dd>
                    </div>
                @endif

                @if($nfcTag->lastScannedBy)
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Scanned By</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $nfcTag->lastScannedBy->name }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        <!-- Patient Information -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Patient Assignment</h2>
                @if($nfcTag->patient)
                    <form id="unassign-form" method="POST" action="{{ route('admin.nfc-tags.unassign', $nfcTag) }}">
                        @csrf
                        <button 
                            type="button" 
                            onclick="showConfirmModal('unassign-form', 'Unassign patient from this tag?', 'The tag will remain active but will not be linked to any patient.', 'orange')"
                            class="inline-flex items-center gap-2 rounded-lg border-2 border-orange-500 bg-orange-50 px-4 py-2 text-sm font-semibold text-orange-700 transition hover:bg-orange-100 dark:border-orange-500 dark:bg-orange-900/20 dark:text-orange-400 dark:hover:bg-orange-900/30"
                        >
                            <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"></path>
                            </svg>
                            Unassign Patient
                        </button>
                    </form>
                @endif
            </div>
            @if($nfcTag->patient)
                <dl class="mt-4 space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Patient Name</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            <a href="{{ route('admin.patients.show', $nfcTag->patient) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                {{ $nfcTag->patient->first_name }} {{ $nfcTag->patient->last_name }}
                            </a>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $nfcTag->patient->date_of_birth->format('F d, Y') }}
                            ({{ $nfcTag->patient->date_of_birth->age }} years old)
                        </dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ ucfirst($nfcTag->patient->gender) }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $nfcTag->patient->contact_number ?? 'N/A' }}
                        </dd>
                    </div>
                </dl>
            @else
                <div class="mt-4 rounded-lg bg-gray-50 p-6 text-center dark:bg-gray-700">
                    <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <p class="mt-4 text-sm font-medium text-gray-500 dark:text-gray-400">Not assigned to any patient</p>
                    <p class="mt-2 text-sm text-gray-400">Use the edit form to assign this tag to a patient</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Soft Delete Tag -->
    <div class="rounded-lg border-l-4 {{ $nfcTag->patient_id ? 'border-yellow-400 bg-yellow-50 dark:bg-yellow-900/20' : 'border-red-400 bg-red-50 dark:bg-red-900/20' }} p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-medium {{ $nfcTag->patient_id ? 'text-yellow-800 dark:text-yellow-200' : 'text-red-800 dark:text-red-200' }}">Danger Zone</h3>
                @if($nfcTag->patient_id)
                    <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                        ⚠️ This tag is assigned to <strong>{{ $nfcTag->patient->first_name }} {{ $nfcTag->patient->last_name }}</strong>. 
                        You must unassign it first before deleting.
                    </p>
                @else
                    <p class="mt-1 text-sm text-red-700 dark:text-red-300">
                        Move this NFC tag to trash. You can restore it later from the "Deleted Tags" page.
                    </p>
                @endif
            </div>
            <form id="delete-form" method="POST" action="{{ route('admin.nfc-tags.destroy', $nfcTag) }}">
                @csrf
                @method('DELETE')
                <x-button 
                    variant="danger" 
                    type="button" 
                    :disabled="$nfcTag->patient_id ? true : false"
                    onclick="{{ $nfcTag->patient_id ? '' : 'showConfirmModal(\'delete-form\', \'Move this NFC tag to trash?\', \'You can restore it later from the Deleted Tags page.\', \'red\')' }}"
                >
                    {{ $nfcTag->patient_id ? 'Cannot Delete (Assigned)' : 'Move to Trash' }}
                </x-button>
            </form>
        </div>
    </div>
</div>
@endsection

