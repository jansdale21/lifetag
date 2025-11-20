@extends('layouts.admin')

@section('title', 'Visit History - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.patients.show', $patient) }}" class="mb-2 flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400">
                <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Back to Patient
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                Visit History - {{ $patient->first_name }} {{ $patient->last_name }}
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Complete medical visit timeline
            </p>
        </div>
        <a href="{{ route('admin.patients.visits.create', $patient) }}" class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            New Visit
        </a>
    </div>

    @if($visits->count() > 0)
        <!-- Timeline -->
        <div class="relative">
            <!-- Timeline line -->
            <div class="absolute left-8 top-0 h-full w-0.5 bg-gray-200 dark:bg-gray-700"></div>

            <div class="space-y-6">
                @foreach($visits as $visit)
                    <div class="relative pl-20">
                        <!-- Timeline dot -->
                        <div class="absolute left-6 flex h-4 w-4 items-center justify-center">
                            <div class="h-3 w-3 rounded-full 
                                @if($visit->visit_type === 'emergency') bg-red-500
                                @elseif($visit->visit_type === 'immunization') bg-green-500
                                @elseif($visit->visit_type === 'sick-visit') bg-yellow-500
                                @else bg-blue-500
                                @endif"></div>
                        </div>

                        <!-- Visit card -->
                        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                            <div class="mb-4 flex items-start justify-between">
                                <div>
                                    <div class="mb-2 flex items-center gap-3">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                            {{ $visit->visit_date->format('F d, Y') }}
                                        </h3>
                                        <span class="rounded-full px-3 py-1 text-xs font-medium
                                            @if($visit->visit_type === 'emergency') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                            @elseif($visit->visit_type === 'immunization') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                            @elseif($visit->visit_type === 'sick-visit') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                            @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                            @endif">
                                            {{ ucwords(str_replace('-', ' ', $visit->visit_type)) }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $visit->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.patients.visits.show', [$patient, $visit]) }}" 
                                       class="rounded-lg bg-blue-50 px-3 py-1.5 text-sm text-blue-700 hover:bg-blue-100 dark:bg-blue-900 dark:text-blue-300">
                                        View Details
                                    </a>
                                    <a href="{{ route('admin.patients.visits.edit', [$patient, $visit]) }}" 
                                       class="rounded-lg bg-gray-50 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                                        Edit
                                    </a>
                                </div>
                            </div>

                            <!-- SOAP Summary -->
                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                @if($visit->subjective)
                                    <div>
                                        <h4 class="mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                            <span class="rounded bg-blue-100 px-2 py-0.5 text-xs text-blue-800 dark:bg-blue-900 dark:text-blue-200">S</span>
                                            Subjective
                                        </h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ Str::limit($visit->subjective, 100) }}</p>
                                    </div>
                                @endif

                                @if($visit->assessment)
                                    <div>
                                        <h4 class="mb-1 text-sm font-medium text-gray-700 dark:text-gray-300">
                                            <span class="rounded bg-yellow-100 px-2 py-0.5 text-xs text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">A</span>
                                            Assessment
                                        </h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ Str::limit($visit->assessment, 100) }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Associated records -->
                            @if($visit->vitalSigns->count() > 0 || $visit->growthRecords->count() > 0)
                                <div class="mt-4 flex gap-4 border-t border-gray-200 pt-4 dark:border-gray-700">
                                    @if($visit->vitalSigns->count() > 0)
                                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                            </svg>
                                            Vital signs recorded
                                        </div>
                                    @endif
                                    @if($visit->growthRecords->count() > 0)
                                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                            </svg>
                                            Growth measured
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $visits->links() }}
        </div>
    @else
        <div class="rounded-lg bg-white p-12 text-center shadow dark:bg-gray-800">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No visit records</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by creating a new visit record.</p>
            <div class="mt-6">
                <a href="{{ route('admin.patients.visits.create', $patient) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    New Visit
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
