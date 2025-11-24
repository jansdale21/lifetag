@extends('layouts.admin')

@section('title', 'Patient Details - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="space-y-6">
    <!-- Header with Patient Info -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $patient->first_name }} {{ $patient->last_name }}
                </h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">
                    {{ $patient->date_of_birth->age }} years old • 
                    {{ ucfirst($patient->gender) }} • 
                    Patient #{{ $patient->id }}
                </p>
                @if($patient->nfcTag)
                    <p class="mt-1 text-sm text-green-600 dark:text-green-400">
                        <svg class="inline h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        NFC Tag: {{ $patient->nfcTag->tag_uid }}
                    </p>
                @else
                    <p class="mt-1 text-sm text-yellow-600 dark:text-yellow-400">
                        <svg class="inline h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        No NFC Tag Assigned
                    </p>
                @endif
            </div>
            
            <div class="flex gap-2">
                <a href="{{ route('admin.patients.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors flex items-center">
                    <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back
                </a>
                @if(!$patient->nfcTag)
                    <a href="{{ route('admin.nfc-tags.create', ['patient_id' => $patient->id]) }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors flex items-center">
                        <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Assign NFC Tag
                    </a>
                @endif
                <a href="{{ route('admin.patients.edit', $patient) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors flex items-center">
                    <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit
                </a>
            </div>
        </div>

        <!-- Quick Stats Row -->
        <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $patient->visits->count() }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Total Visits</div>
            </div>
            <div class="text-center p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $patient->appointments->where('status', 'confirmed')->count() }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Upcoming</div>
            </div>
            <div class="text-center p-3 bg-purple-50 dark:bg-purple-900/20 rounded-lg">
                <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $patient->parents->count() }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Parents</div>
            </div>
            <div class="text-center p-3 bg-orange-50 dark:bg-orange-900/20 rounded-lg">
                <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $patient->created_at->diffForHumans(null, true) }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Patient Since</div>
            </div>
        </div>
    </div>

    <!-- Resume Consultation Alert (if redirected from queue) -->
    @if(session('resumeVisit'))
        <div class="bg-gradient-to-r from-green-600 to-green-700 dark:from-green-700 dark:to-green-800 rounded-lg shadow-lg p-6 text-white">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">Consultation In Progress</h2>
                        <p class="mt-1 text-green-100">Review the patient's medical history below before continuing with the consultation.</p>
                    </div>
                </div>
                <a href="{{ route('admin.visits.quick-edit', session('resumeVisit')) }}" class="px-6 py-3 bg-white text-green-600 hover:bg-green-50 font-semibold rounded-lg transition-colors shadow-md whitespace-nowrap flex items-center">
                    <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Resume Consultation
                </a>
            </div>
        </div>
    @endif

    <!-- Main Action: Record Visit -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-700 dark:to-blue-800 rounded-lg shadow-lg p-6 text-white">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold">Record a New Visit</h2>
                <p class="mt-1 text-blue-100">Checkup, vitals, growth, diagnosis, and treatment - all in one form</p>
            </div>
            <a href="{{ route('admin.visits.create', $patient) }}" class="px-6 py-3 bg-white text-blue-600 hover:bg-blue-50 font-semibold rounded-lg transition-colors shadow-md whitespace-nowrap flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                New Visit
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content: Visit History -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white flex items-center">
                        <svg class="h-6 w-6 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Visit History
                    </h2>
                    <a href="{{ route('admin.visits.trashed') }}" class="flex items-center gap-1 text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Trash
                    </a>
                </div>

                @if($patient->visits->count() > 0)
                    <div class="space-y-4">
                        @foreach($patient->visits->take(10) as $visit)
                            <div class="border-l-4 @if($loop->first) border-blue-500 @else border-gray-300 dark:border-gray-600 @endif pl-4 py-3 bg-gray-50 dark:bg-gray-700/50 rounded-r-lg">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $visit->visit_date->format('M d, Y') }}
                                            </span>
                                            <span class="px-2 py-0.5 text-xs font-medium rounded-full
                                                @if($visit->visit_type === 'checkup') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                @elseif($visit->visit_type === 'sick_visit') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                @elseif($visit->visit_type === 'vaccination') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                                @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                                @endif">
                                                {{ str_replace('_', ' ', ucfirst($visit->visit_type)) }}
                                            </span>
                                        </div>
                                        
                                        @if($visit->assessment)
                                            <p class="text-sm text-gray-700 dark:text-gray-300 font-medium">{{ $visit->assessment }}</p>
                                        @endif
                                        
                                        @if($visit->subjective)
                                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ Str::limit($visit->subjective, 100) }}</p>
                                        @endif

                                        <!-- Show vitals & growth inline -->
                                        <div class="flex flex-wrap gap-4 mt-2 text-xs text-gray-600 dark:text-gray-400">
                                            @if($visit->vitalSigns->first())
                                                @php $vital = $visit->vitalSigns->first(); @endphp
                                                @if($vital->temperature)
                                                    <span>🌡️ {{ $vital->temperature }}°C</span>
                                                @endif
                                                @if($vital->pulse_rate)
                                                    <span>💓 {{ $vital->pulse_rate }} bpm</span>
                                                @endif
                                            @endif
                                            @if($visit->growthRecords->first())
                                                @php $growth = $visit->growthRecords->first(); @endphp
                                                @if($growth->weight)
                                                    <span>⚖️ {{ $growth->weight }} kg</span>
                                                @endif
                                                @if($growth->height)
                                                    <span>📏 {{ $growth->height }} cm</span>
                                                @endif
                                            @endif
                                        </div>

                                        <!-- Show vaccinations inline -->
                                        @if($visit->vaccinations && $visit->vaccinations->count() > 0)
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                @foreach($visit->vaccinations as $vaccination)
                                                    <span class="inline-flex items-center px-2 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200 text-xs font-medium rounded-full">
                                                        💉 {{ $vaccination->vaccine_name }}
                                                        @if($vaccination->dose_number && $vaccination->total_doses_required)
                                                            ({{ $vaccination->dose_number }}/{{ $vaccination->total_doses_required }})
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <!-- Show prescriptions inline -->
                                        @if($visit->prescriptions && $visit->prescriptions->count() > 0)
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                @foreach($visit->prescriptions as $prescription)
                                                    <span class="inline-flex items-center px-2 py-1 bg-pink-100 dark:bg-pink-900/30 text-pink-800 dark:text-pink-200 text-xs font-medium rounded-full">
                                                        💊 {{ $prescription->medication_name }} {{ $prescription->strength }}
                                                        @if($prescription->duration_days)
                                                            ({{ $prescription->duration_days }}d)
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="ml-4 flex gap-2 items-center">
                                        <a href="{{ route('admin.patients.visits.show', [$patient, $visit]) }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 text-sm font-medium whitespace-nowrap">
                                            View →
                                        </a>
                                        <button type="button" 
                                                onclick="openDeleteModal({{ $visit->id }}, '{{ $visit->visit_date->format('M d, Y') }}')"
                                                class="text-red-600 hover:text-red-700 dark:text-red-400 text-sm font-medium">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($patient->visits->count() > 10)
                        <div class="mt-4 text-center">
                            <a href="{{ route('admin.patients.visits.index', $patient) }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 text-sm font-medium">
                                View All {{ $patient->visits->count() }} Visits →
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="mt-4 text-gray-600 dark:text-gray-400">No visits recorded yet</p>
                        <a href="{{ route('admin.visits.create', $patient) }}" class="mt-4 inline-block px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                            Record First Visit
                        </a>
                    </div>
                @endif
            </div>

            <!-- Upcoming Appointments -->
            @if($patient->appointments->where('status', 'confirmed')->count() > 0)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Upcoming Appointments</h2>
                    <div class="space-y-3">
                        @foreach($patient->appointments->where('status', 'confirmed')->take(3) as $appointment)
                            <div class="flex items-center justify-between p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                <div>
                                    <div class="font-medium text-gray-900 dark:text-white">
                                        {{ $appointment->appointment_date->format('M d, Y') }} at {{ $appointment->appointment_time }}
                                    </div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">{{ $appointment->reason ?? 'Checkup' }}</div>
                                </div>
                                <span class="px-3 py-1 bg-blue-600 text-white text-xs font-medium rounded-full">Confirmed</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar: Patient Info -->
        <div class="space-y-4">
            <!-- Basic Patient Information -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Patient Information</h3>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Date of Birth</dt>
                        <dd class="text-gray-900 dark:text-white font-medium">{{ $patient->date_of_birth->format('M d, Y') }} ({{ $patient->date_of_birth->age }} years old)</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 dark:text-gray-400">Gender</dt>
                        <dd class="text-gray-900 dark:text-white font-medium">{{ ucfirst($patient->gender) }}</dd>
                    </div>
                    @if($patient->blood_type)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Blood Type</dt>
                            <dd class="text-gray-900 dark:text-white font-medium">{{ $patient->blood_type }}</dd>
                        </div>
                    @endif
                    @if($patient->guardian_relationship)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Guardian</dt>
                            <dd class="text-gray-900 dark:text-white font-medium">{{ ucfirst(str_replace('_', ' ', $patient->guardian_relationship)) }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Contact Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Contact Information</h3>
                <dl class="space-y-3 text-sm">
                    @if($patient->contact_number)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Phone</dt>
                            <dd class="text-gray-900 dark:text-white font-medium">{{ $patient->contact_number }}</dd>
                        </div>
                    @endif
                    @if($patient->email)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Email</dt>
                            <dd class="text-gray-900 dark:text-white font-medium break-all">{{ $patient->email }}</dd>
                        </div>
                    @endif
                    @if($patient->address_line_1 || $patient->city)
                        <div>
                            <dt class="text-gray-500 dark:text-gray-400">Address</dt>
                            <dd class="text-gray-900 dark:text-white">
                                @if($patient->address_line_1)
                                    {{ $patient->address_line_1 }}<br>
                                @endif
                                @if($patient->address_line_2)
                                    {{ $patient->address_line_2 }}<br>
                                @endif
                                @if($patient->barangay || $patient->city || $patient->province)
                                    {{ implode(', ', array_filter([$patient->barangay, $patient->city, $patient->province])) }}
                                    @if($patient->postal_code)
                                        {{ $patient->postal_code }}
                                    @endif
                                @endif
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Medical Information -->
            @if($patient->allergies || $patient->chronic_conditions || $patient->current_medications)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-red-200 dark:border-red-700 p-6">
                    <h3 class="text-lg font-semibold text-red-600 dark:text-red-400 mb-4 flex items-center">
                        <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        Medical Alerts
                    </h3>
                    <dl class="space-y-3 text-sm">
                        @if($patient->allergies)
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400 font-medium">Allergies</dt>
                                <dd class="text-gray-900 dark:text-white mt-1">{{ $patient->allergies }}</dd>
                            </div>
                        @endif
                        @if($patient->chronic_conditions)
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400 font-medium">Chronic Conditions</dt>
                                <dd class="text-gray-900 dark:text-white mt-1">{{ $patient->chronic_conditions }}</dd>
                            </div>
                        @endif
                        @if($patient->current_medications)
                            <div>
                                <dt class="text-gray-500 dark:text-gray-400 font-medium">Current Medications</dt>
                                <dd class="text-gray-900 dark:text-white mt-1">{{ $patient->current_medications }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <!-- Birth Information -->
            @if($patient->birth_weight || $patient->birth_length || $patient->birth_head_circumference)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Birth Information</h3>
                    <dl class="space-y-3 text-sm">
                        @if($patient->birth_weight)
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">Birth Weight</dt>
                                <dd class="text-gray-900 dark:text-white font-medium">{{ $patient->birth_weight }} kg</dd>
                            </div>
                        @endif
                        @if($patient->birth_length)
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">Birth Length</dt>
                                <dd class="text-gray-900 dark:text-white font-medium">{{ $patient->birth_length }} cm</dd>
                            </div>
                        @endif
                        @if($patient->birth_head_circumference)
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">Head Circumference</dt>
                                <dd class="text-gray-900 dark:text-white font-medium">{{ $patient->birth_head_circumference }} cm</dd>
                            </div>
                        @endif
                        @if($patient->gestational_age)
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">Gestational Age</dt>
                                <dd class="text-gray-900 dark:text-white font-medium">{{ $patient->gestational_age }} weeks</dd>
                            </div>
                        @endif
                        @if($patient->birth_type)
                            <div class="flex justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">Birth Type</dt>
                                <dd class="text-gray-900 dark:text-white font-medium">{{ ucfirst(str_replace('_', ' ', $patient->birth_type)) }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <!-- Linked Parents -->
            @if($patient->parents->count() > 0)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Parent Accounts</h3>
                    <div class="space-y-3">
                        @foreach($patient->parents as $parent)
                            <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <div class="font-medium text-gray-900 dark:text-white">{{ $parent->name }}</div>
                                <div class="text-xs text-gray-600 dark:text-gray-400 mt-1">{{ $parent->email }}</div>
                                @if($parent->pivot->verification_status === 'verified')
                                    <span class="mt-2 inline-block px-2 py-0.5 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 text-xs font-medium rounded-full">
                                        ✓ Verified
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Latest Measurements -->
            @php
                $latestVital = $patient->vitalSigns->first();
                $latestGrowth = $patient->growthRecords->first();
            @endphp
            @if($latestVital || $latestGrowth)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Latest Measurements</h3>
                    <dl class="space-y-3 text-sm">
                        @if($latestGrowth)
                            @if($latestGrowth->weight)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Weight</dt>
                                    <dd class="text-gray-900 dark:text-white font-medium">{{ $latestGrowth->weight }} kg</dd>
                                </div>
                            @endif
                            @if($latestGrowth->height)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Height</dt>
                                    <dd class="text-gray-900 dark:text-white font-medium">{{ $latestGrowth->height }} cm</dd>
                                </div>
                            @endif
                        @endif
                        @if($latestVital)
                            @if($latestVital->temperature)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Temperature</dt>
                                    <dd class="text-gray-900 dark:text-white font-medium">{{ $latestVital->temperature }}°C</dd>
                                </div>
                            @endif
                            @if($latestVital->blood_pressure)
                                <div class="flex justify-between">
                                    <dt class="text-gray-500 dark:text-gray-400">Blood Pressure</dt>
                                    <dd class="text-gray-900 dark:text-white font-medium">{{ $latestVital->blood_pressure }}</dd>
                                </div>
                            @endif
                        @endif
                        <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('admin.patients.growth.charts', $patient) }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 text-sm font-medium">
                                View Growth Charts →
                            </a>
                        </div>
                    </dl>
                </div>
            @endif
        </div>
    </div>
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
                Are you sure you want to delete the visit record from <span id="deleteDate" class="font-semibold"></span>? This action cannot be undone.
            </p>
            <form id="deleteForm" method="POST">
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
function openDeleteModal(visitId, visitDate) {
    document.getElementById('deleteDate').textContent = visitDate;
    document.getElementById('deleteForm').action = `/admin/patients/{{ $patient->id }}/visits/${visitId}`;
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
