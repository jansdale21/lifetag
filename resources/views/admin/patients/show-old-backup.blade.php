@extends('layouts.admin')

@section('title', 'Patient Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="space-y-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $patient->first_name }} {{ $patient->last_name }}
                </h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Patient ID: #{{ $patient->id }} • Created {{ $patient->created_at->format('M d, Y') }}
                </p>
            </div>
        </div>
        
        <!-- Action Buttons - Mobile Responsive -->
        <div class="flex flex-wrap gap-2 md:gap-3">
            <x-button variant="secondary" :href="route('admin.patients.index')" class="flex-shrink-0">
                <x-icon.arrow direction="left" />
                <span class="hidden sm:inline">Back to Patients</span>
                <span class="sm:hidden">Back</span>
            </x-button>
            <x-button :href="route('admin.patients.edit', $patient)" class="flex-shrink-0">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                <span class="hidden sm:inline">Edit Patient</span>
                <span class="sm:hidden">Edit</span>
            </x-button>
            <x-button :href="route('admin.patients.visits.create', $patient)" variant="primary" class="flex-shrink-0">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <span class="hidden sm:inline">New Visit</span>
                <span class="sm:hidden">Visit</span>
            </x-button>
            <x-button :href="route('admin.patients.visits.index', $patient)" variant="secondary" class="flex-shrink-0">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="hidden sm:inline">Visit History</span>
                <span class="sm:hidden">History</span>
            </x-button>
            <x-button :href="route('admin.patients.growth.charts', $patient)" variant="secondary" class="flex-shrink-0">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
                <span class="hidden md:inline">Growth Charts</span>
                <span class="md:hidden">Growth</span>
            </x-button>
            <x-button :href="route('admin.patients.vaccinations.index', $patient)" variant="secondary" class="flex-shrink-0">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
                <span class="hidden lg:inline">💉 Vaccinations</span>
                <span class="lg:hidden">💉</span>
            </x-button>
            <x-button :href="route('admin.patients.prescriptions.index', $patient)" variant="secondary" class="flex-shrink-0">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <span class="hidden lg:inline">💊 Prescriptions</span>
                <span class="lg:hidden">💊</span>
            </x-button>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Left Column: Patient Info -->
        <div class="space-y-6 lg:col-span-2">
            <!-- Basic Information -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->first_name }} {{ $patient->last_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $patient->date_of_birth->format('M d, Y') }} ({{ $patient->date_of_birth->age }} years old)
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ ucfirst($patient->gender) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact Number</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->contact_number ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->email ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Height</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->height ? $patient->height . ' cm' : 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Weight</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->weight ? $patient->weight . ' kg' : 'N/A' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Address</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->address ?? 'N/A' }}</dd>
                    </div>
                    @if($patient->medical_notes)
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Medical Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->medical_notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Recent Appointments -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Appointments</h2>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400">View All</a>
                </div>
                @if($patient->appointments->count() > 0)
                    <div class="space-y-3">
                        @foreach($patient->appointments as $appointment)
                            <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">
                                        {{ $appointment->appointment_date->format('M d, Y') }} at {{ $appointment->appointment_time }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ $appointment->reason ?? 'General checkup' }}</div>
                                </div>
                                <span class="rounded-full px-2 py-1 text-xs font-medium
                                    @if($appointment->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                    @elseif($appointment->status === 'confirmed') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                    @elseif($appointment->status === 'cancelled') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                    @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                                    @endif">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-sm text-gray-500 dark:text-gray-400">No appointments yet</p>
                @endif
            </div>

            <!-- Medical Records -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Medical Records</h2>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400">View All</a>
                </div>
                @if($patient->medicalRecords->count() > 0)
                    <div class="space-y-3">
                        @foreach($patient->medicalRecords as $record)
                            <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <div class="mb-2 flex items-center justify-between">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $record->visit_date->format('M d, Y') }}</div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ ucfirst($record->record_type) }}</span>
                                </div>
                                @if($record->diagnosis)
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $record->diagnosis }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-sm text-gray-500 dark:text-gray-400">No medical records yet</p>
                @endif
            </div>

            <!-- Growth Records -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Growth Records</h2>
                    <a href="{{ route('admin.patients.growth.create', $patient) }}" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        + Add Record
                    </a>
                </div>
                @if($patient->growthRecords && $patient->growthRecords->count() > 0)
                    <div class="space-y-3">
                        @foreach($patient->growthRecords->take(3) as $record)
                            <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <div class="mb-1 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $record->measurement_date->format('M d, Y') }}
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs text-gray-600 dark:text-gray-400">
                                    @if($record->weight)
                                        <div>Weight: {{ $record->weight }} kg</div>
                                    @endif
                                    @if($record->height)
                                        <div>Height: {{ $record->height }} cm</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-sm text-gray-500 dark:text-gray-400">No growth records yet</p>
                @endif
            </div>

            <!-- Vital Signs -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Vital Signs</h2>
                    <a href="{{ route('admin.patients.vitals.create', $patient) }}" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        + Add Record
                    </a>
                </div>
                @if($patient->vitalSigns && $patient->vitalSigns->count() > 0)
                    <div class="space-y-3">
                        @foreach($patient->vitalSigns->take(3) as $vital)
                            <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <div class="mb-1 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $vital->measurement_datetime->format('M d, Y H:i') }}
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs text-gray-600 dark:text-gray-400">
                                    @if($vital->temperature)
                                        <div>Temp: {{ $vital->temperature }}°C</div>
                                    @endif
                                    @if($vital->pulse_rate)
                                        <div>Pulse: {{ $vital->pulse_rate }} bpm</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-sm text-gray-500 dark:text-gray-400">No vital signs recorded yet</p>
                @endif
            </div>
        </div>

        <!-- Right Column: Quick Info -->
        <div class="space-y-6">
            <!-- NFC Tag Status -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">NFC Tag</h2>
                @if($patient->nfcTag)
                    <div class="space-y-3">
                        <div class="flex items-center gap-2 text-green-600 dark:text-green-400">
                            <svg class="size-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="font-medium">Tag Assigned</span>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tag UID</dt>
                            <dd class="mt-1 font-mono text-sm text-gray-900 dark:text-white">{{ $patient->nfcTag->tag_uid }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                            <dd class="mt-1 text-sm">
                                <x-status-badge :active="$patient->nfcTag->is_active" />
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Assigned On</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $patient->nfcTag->created_at->format('M d, Y') }}</dd>
                        </div>
                    </div>
                @else
                    <div class="text-center">
                        <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No NFC tag assigned</p>
                        <a href="{{ route('admin.nfc-tags.create', ['patient_id' => $patient->id]) }}" class="mt-3 inline-block rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600">
                            Assign Tag
                        </a>
                    </div>
                @endif
            </div>

            <!-- Linked Parents -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Linked Parents</h2>
                @if($patient->parentLinks->count() > 0)
                    <div class="space-y-3">
                        @foreach($patient->parentLinks as $link)
                            <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $link->parent->name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $link->parent->email }}</div>
                                <div class="mt-2 flex items-center gap-2">
                                    <span class="rounded-full px-2 py-1 text-xs font-medium
                                        @if($link->verification_status === 'verified') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @elseif($link->verification_status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                        @endif">
                                        {{ ucfirst($link->verification_status) }}
                                    </span>
                                    @if($link->verification_method)
                                        <span class="text-xs text-gray-500 dark:text-gray-400">via {{ $link->verification_method }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-sm text-gray-500 dark:text-gray-400">No parent accounts linked</p>
                @endif
            </div>

            <!-- Quick Stats -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Quick Stats</h2>
                <dl class="space-y-3">
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Appointments</dt>
                        <dd class="text-sm font-semibold text-gray-900 dark:text-white">{{ $patient->appointments->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Medical Records</dt>
                        <dd class="text-sm font-semibold text-gray-900 dark:text-white">{{ $patient->medicalRecords->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Linked Parents</dt>
                        <dd class="text-sm font-semibold text-gray-900 dark:text-white">{{ $patient->parents->count() }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Account Created</dt>
                        <dd class="text-sm font-semibold text-gray-900 dark:text-white">{{ $patient->created_at->diffForHumans() }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>

@endsection
