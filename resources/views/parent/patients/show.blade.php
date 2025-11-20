@extends('layouts.parent')

@section('title', $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <!-- Back Button -->
    <a href="{{ route('parent.patients.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 mb-6 transition-colors">
        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to My Children
    </a>

    <!-- Hero Section with Patient Profile -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-xl overflow-hidden mb-8">
        <div class="p-8 text-white">
            <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
                <!-- Avatar -->
                <div class="flex-shrink-0">
                    <div class="h-32 w-32 rounded-full bg-white/20 backdrop-blur-sm border-4 border-white/30 flex items-center justify-center">
                        <span class="text-5xl font-bold text-white">
                            {{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name, 0, 1) }}
                        </span>
                    </div>
                </div>

                <!-- Patient Info -->
                <div class="flex-grow">
                    <h1 class="text-4xl font-bold mb-2">{{ $patient->first_name }} {{ $patient->last_name }}</h1>
                    <div class="flex flex-wrap items-center gap-4 text-white/90">
                        <span class="flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $patient->date_of_birth->format('F d, Y') }}
                        </span>
                        <span class="bg-white/20 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $patient->date_of_birth->age }} years old
                        </span>
                        <span class="bg-white/20 px-3 py-1 rounded-full text-sm font-medium">
                            {{ ucfirst($patient->gender) }}
                        </span>
                        @if($patient->blood_type)
                        <span class="bg-red-500/80 px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                            🩸 {{ $patient->blood_type }}
                        </span>
                        @endif
                    </div>
                    
                    @if($patient->nfcTag)
                    <div class="mt-4 inline-flex items-center bg-white/10 backdrop-blur-sm px-4 py-2 rounded-lg border border-white/20">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <div>
                            <p class="text-xs text-white/70">NFC Tag</p>
                            <p class="font-mono font-semibold">{{ $patient->nfcTag->tag_uid }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="flex flex-col gap-3">
                    <a href="{{ route('parent.appointments.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl">
                        <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Book Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Critical Health Alerts -->
    @if($patient->allergies || $patient->chronic_conditions || $patient->current_medications)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        @if($patient->allergies)
        <div class="bg-red-50 dark:bg-red-900/20 border-2 border-red-200 dark:border-red-800 rounded-xl p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-red-900 dark:text-red-100 mb-1">⚠️ Allergies</h3>
                    <p class="text-sm text-red-800 dark:text-red-200">{{ $patient->allergies }}</p>
                </div>
            </div>
        </div>
        @endif

        @if($patient->chronic_conditions)
        <div class="bg-orange-50 dark:bg-orange-900/20 border-2 border-orange-200 dark:border-orange-800 rounded-xl p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-orange-900 dark:text-orange-100 mb-1">📋 Chronic Conditions</h3>
                    <p class="text-sm text-orange-800 dark:text-orange-200">{{ $patient->chronic_conditions }}</p>
                </div>
            </div>
        </div>
        @endif

        @if($patient->current_medications)
        <div class="bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-800 rounded-xl p-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-blue-900 dark:text-blue-100 mb-1">💊 Current Medications</h3>
                    <p class="text-sm text-blue-800 dark:text-blue-200">{{ $patient->current_medications }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Appointments Section -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Appointments</h2>
            <a href="{{ route('parent.appointments.create') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 text-sm font-medium">
                + Book Appointment
            </a>
        </div>

        @if($patient->appointments->isEmpty())
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <p class="text-gray-500 dark:text-gray-400">No appointments scheduled</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($patient->appointments->take(5) as $appointment)
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F d, Y') }}
                                at {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                            </p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $appointment->reason }}</p>
                        </div>
                        <x-appointment-status-badge :status="$appointment->status" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Medical Records / Visit History Section -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white flex items-center">
                Visit History
            </h2>
        </div>

        @php
            $recentVisits = $patient->visits()->orderBy('visit_date', 'desc')->limit(10)->get();
        @endphp

        @if($recentVisits->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-16 w-16 text-gray-300 dark:text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <p class="text-gray-500 dark:text-gray-400 font-medium">No visit records available</p>
                <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Visit history will appear here after clinic appointments</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($recentVisits as $visit)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-5 hover:shadow-md transition-shadow">
                        <!-- Visit Header -->
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white text-lg">
                                    {{ $visit->visit_date->format('F d, Y') }}
                                </h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    <span class="inline-flex items-center">
                                        <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $visit->visit_date->diffForHumans() }}
                                    </span>
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $visit->visit_type === 'checkup' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300' : '' }}
                                {{ $visit->visit_type === 'vaccination' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : '' }}
                                {{ $visit->visit_type === 'consultation' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300' : '' }}
                                {{ $visit->visit_type === 'follow_up' ? 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300' : '' }}
                                {{ $visit->visit_type === 'emergency' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $visit->visit_type)) }}
                            </span>
                        </div>

                        <!-- Chief Complaint -->
                        @if($visit->chiefComplaints && $visit->chiefComplaints->isNotEmpty())
                        <div class="mb-3">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Chief Complaint:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($visit->chiefComplaints as $complaint)
                                    <span class="inline-flex items-center px-2 py-1 bg-yellow-50 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-300 text-sm rounded">
                                        {{ $complaint->complaint }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Diagnosis -->
                        @if($visit->diagnosisCodes && $visit->diagnosisCodes->isNotEmpty())
                        <div class="mb-3">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Diagnosis:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($visit->diagnosisCodes as $diagnosis)
                                    <span class="inline-flex items-center px-2 py-1 bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-300 text-sm rounded">
                                        {{ $diagnosis->description }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- Assessment -->
                        @if($visit->assessment)
                        <div class="mb-3 bg-blue-50 dark:bg-blue-900/10 rounded p-3">
                            <p class="text-xs font-medium text-blue-700 dark:text-blue-400 mb-1">Assessment:</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $visit->assessment }}</p>
                        </div>
                        @endif

                        <!-- Treatment Plan -->
                        @if($visit->plan)
                        <div class="mb-3 bg-green-50 dark:bg-green-900/10 rounded p-3">
                            <p class="text-xs font-medium text-green-700 dark:text-green-400 mb-1">Treatment Plan:</p>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $visit->plan }}</p>
                        </div>
                        @endif

                        <!-- Notes -->
                        @if($visit->notes)
                        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Additional Notes:</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $visit->notes }}</p>
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Vaccinations Section -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Vaccination History</h2>

        @if($patient->vaccinations->isEmpty())
            <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                </svg>
                <p class="text-gray-500 dark:text-gray-400">No vaccination records available</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($patient->vaccinations as $vaccination)
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $vaccination->vaccine_name }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                Date: {{ \Carbon\Carbon::parse($vaccination->administered_date)->format('F d, Y') }}
                            </p>
                            @if($vaccination->batch_number)
                                <p class="text-xs text-gray-500 dark:text-gray-500">Batch: {{ $vaccination->batch_number }}</p>
                            @endif
                        </div>
                        <svg class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Medical History Section -->
    @if($patient->birth_weight || $patient->allergies || $patient->chronic_conditions || $patient->family_history)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">📋 Medical History</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Birth Information -->
            @if($patient->birth_weight || $patient->birth_length || $patient->gestational_age_weeks)
            <div class="col-span-full">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-3 flex items-center">
                    <svg class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    Birth Information
                </h3>
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @if($patient->birth_weight)
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Birth Weight</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $patient->birth_weight }} kg</p>
                    </div>
                    @endif
                    @if($patient->birth_length)
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Birth Length</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $patient->birth_length }} cm</p>
                    </div>
                    @endif
                    @if($patient->birth_head_circumference)
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Head Circumference</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $patient->birth_head_circumference }} cm</p>
                    </div>
                    @endif
                    @if($patient->gestational_age_weeks)
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Gestational Age</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $patient->gestational_age_weeks }} weeks</p>
                    </div>
                    @endif
                    @if($patient->delivery_type)
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Delivery Type</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ ucfirst($patient->delivery_type) }}</p>
                    </div>
                    @endif
                    @if($patient->apgar_score_1min || $patient->apgar_score_5min)
                    <div>
                        <p class="text-xs text-gray-600 dark:text-gray-400">Apgar Score</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            @if($patient->apgar_score_1min)1min: {{ $patient->apgar_score_1min }}@endif
                            @if($patient->apgar_score_1min && $patient->apgar_score_5min) / @endif
                            @if($patient->apgar_score_5min)5min: {{ $patient->apgar_score_5min }}@endif
                        </p>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Allergies -->
            @if($patient->allergies)
            <div>
                <h3 class="text-sm font-medium text-red-600 dark:text-red-400 mb-2 flex items-center">
                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    Allergies
                </h3>
                <p class="text-sm text-gray-900 dark:text-white bg-red-50 dark:bg-red-900/20 p-3 rounded-lg">{{ $patient->allergies }}</p>
            </div>
            @endif

            <!-- Chronic Conditions -->
            @if($patient->chronic_conditions)
            <div>
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Chronic Conditions</h3>
                <p class="text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg">{{ $patient->chronic_conditions }}</p>
            </div>
            @endif

            <!-- Past Illnesses -->
            @if($patient->past_illnesses)
            <div>
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Past Illnesses</h3>
                <p class="text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg">{{ $patient->past_illnesses }}</p>
            </div>
            @endif

            <!-- Family History -->
            @if($patient->family_history)
            <div>
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Family History</h3>
                <p class="text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg">{{ $patient->family_history }}</p>
            </div>
            @endif

            <!-- Current Medications -->
            @if($patient->current_medications)
            <div>
                <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Current Medications</h3>
                <p class="text-sm text-gray-900 dark:text-white bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg">{{ $patient->current_medications }}</p>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Growth Chart Section -->
    @php
        $recentGrowth = $patient->growthRecords()->orderBy('measurement_date', 'desc')->limit(5)->get();
    @endphp
    @if($recentGrowth->isNotEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">📈 Growth Records</h2>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead>
                    <tr class="bg-gray-50 dark:bg-gray-700/50">
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Weight</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Height</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">BMI</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Head Circ.</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($recentGrowth as $growth)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30">
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                            {{ $growth->measurement_date->format('M d, Y') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                            @if($growth->weight)
                                {{ $growth->weight }} kg
                                @if($growth->weight_for_age_percentile)
                                    <span class="text-xs text-gray-500">({{ number_format($growth->weight_for_age_percentile, 1) }}%)</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                            @if($growth->height)
                                {{ $growth->height }} cm
                                @if($growth->height_for_age_percentile)
                                    <span class="text-xs text-gray-500">({{ number_format($growth->height_for_age_percentile, 1) }}%)</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                            @if($growth->bmi)
                                {{ $growth->bmi }}
                                @if($growth->bmi_for_age_percentile)
                                    <span class="text-xs text-gray-500">({{ number_format($growth->bmi_for_age_percentile, 1) }}%)</span>
                                @endif
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                            @if($growth->head_circumference)
                                {{ $growth->head_circumference }} cm
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Developmental Notes -->
        @php
            $latestGrowth = $recentGrowth->first();
        @endphp
        @if($latestGrowth && ($latestGrowth->developmental_milestones || $latestGrowth->nutrition_notes || $latestGrowth->behavior_sleep_notes))
        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
            <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-3">Latest Notes ({{ $latestGrowth->measurement_date->format('M d, Y') }})</h3>
            <div class="space-y-2">
                @if($latestGrowth->developmental_milestones)
                <div class="text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Milestones:</span>
                    <span class="text-gray-900 dark:text-white">{{ $latestGrowth->developmental_milestones }}</span>
                </div>
                @endif
                @if($latestGrowth->nutrition_notes)
                <div class="text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Nutrition:</span>
                    <span class="text-gray-900 dark:text-white">{{ $latestGrowth->nutrition_notes }}</span>
                </div>
                @endif
                @if($latestGrowth->behavior_sleep_notes)
                <div class="text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Behavior/Sleep:</span>
                    <span class="text-gray-900 dark:text-white">{{ $latestGrowth->behavior_sleep_notes }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
    @endif

    <!-- Recent Vital Signs Section -->
    @php
        $recentVitals = $patient->vitalSigns()->orderBy('measurement_datetime', 'desc')->limit(3)->get();
    @endphp
    @if($recentVitals->isNotEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">💓 Recent Vital Signs</h2>
        
        <div class="space-y-4">
            @foreach($recentVitals as $vital)
            <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                <div class="flex justify-between items-start mb-3">
                    <span class="text-sm font-medium text-gray-900 dark:text-white">
                        {{ $vital->measurement_datetime->format('F d, Y - g:i A') }}
                    </span>
                    <span class="text-xs text-gray-500">{{ $vital->measurement_datetime->diffForHumans() }}</span>
                </div>
                
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                    @if($vital->temperature)
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Temperature</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $vital->temperature }}°C
                            @if($vital->hasFever())
                                <span class="text-red-500">🔥</span>
                            @endif
                        </p>
                    </div>
                    @endif
                    
                    @if($vital->pulse_rate)
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Pulse</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $vital->pulse_rate }} bpm</p>
                    </div>
                    @endif
                    
                    @if($vital->respiratory_rate)
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Respiratory</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $vital->respiratory_rate }} /min</p>
                    </div>
                    @endif
                    
                    @if($vital->blood_pressure)
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Blood Pressure</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $vital->blood_pressure }}</p>
                    </div>
                    @endif
                    
                    @if($vital->oxygen_saturation)
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">SpO₂</p>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $vital->oxygen_saturation }}%
                            @if($vital->hasLowOxygenSaturation())
                                <span class="text-red-500">⚠️</span>
                            @endif
                        </p>
                    </div>
                    @endif
                </div>
                
                @if($vital->notes)
                <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-600">
                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $vital->notes }}</p>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
