@extends('layouts.admin')

@section('title', $patient->first_name . ' ' . $patient->last_name . ' - Vaccinations')

@section('content')
<div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <a href="{{ route('admin.patients.show', $patient) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400">
        <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Patient
    </a>

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                💉 Vaccination Records
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ $patient->first_name }} {{ $patient->last_name }}
                • {{ $patient->age }} • {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('M d, Y') }}
            </p>
        </div>
        <a href="{{ route('admin.patients.vaccinations.create', $patient) }}" 
           class="rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700">
            + Record New Vaccination
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 dark:bg-green-900/20">
            <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Vaccination Timeline -->
    @if($vaccinations->isEmpty())
        <div class="rounded-lg bg-white p-12 text-center shadow dark:bg-gray-800">
            <div class="mx-auto mb-4 h-16 w-16 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                <span class="text-3xl">💉</span>
            </div>
            <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">No vaccination records</h3>
            <p class="mb-4 text-gray-600 dark:text-gray-400">Start building this patient's immunization history</p>
            <a href="{{ route('admin.patients.vaccinations.create', $patient) }}" 
               class="inline-block rounded-lg bg-blue-600 px-6 py-2 text-white transition-colors hover:bg-blue-700">
                Record First Vaccination
            </a>
        </div>
    @else
        <div class="rounded-lg bg-white shadow dark:bg-gray-800">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="border-b bg-gray-50 dark:border-gray-700 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Vaccine</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Dose</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Date Given</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Next Due</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Site</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Administrator</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($vaccinations as $vaccination)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $vaccination->vaccine_name }}
                                </div>
                                @if($vaccination->vaccine_manufacturer)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $vaccination->vaccine_manufacturer }}
                                        @if($vaccination->batch_number)
                                            • Batch: {{ $vaccination->batch_number }}
                                        @endif
                                    </div>
                                @endif
                                @if($vaccination->adverse_reactions)
                                    <div class="mt-1 text-xs text-red-600 dark:text-red-400">
                                        ⚠️ Adverse reaction: {{ Str::limit($vaccination->adverse_reactions, 50) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-flex items-center rounded-full 
                                    {{ $vaccination->dose_number >= $vaccination->total_doses_required 
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' 
                                        : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' 
                                    }} px-2.5 py-0.5 text-xs font-medium">
                                    {{ $vaccination->dose_number }} of {{ $vaccination->total_doses_required }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-300">
                                {{ \Carbon\Carbon::parse($vaccination->administered_date)->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if($vaccination->next_due_date)
                                    <span class="text-gray-900 dark:text-gray-300">
                                        {{ \Carbon\Carbon::parse($vaccination->next_due_date)->format('M d, Y') }}
                                    </span>
                                    @if(\Carbon\Carbon::parse($vaccination->next_due_date)->isPast())
                                        <span class="ml-1 text-xs text-red-600 dark:text-red-400">⚠️ Overdue</span>
                                    @endif
                                @else
                                    <span class="text-gray-400 dark:text-gray-500">—</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                {{ $vaccination->administration_site ? ucwords(str_replace('_', ' ', $vaccination->administration_site)) : '—' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                {{ $vaccination->administrator->name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.patients.vaccinations.edit', [$patient, $vaccination]) }}" 
                                       class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.patients.vaccinations.destroy', [$patient, $vaccination]) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this vaccination record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($vaccinations->hasPages())
            <div class="mt-4">
                {{ $vaccinations->links() }}
            </div>
        @endif
    @endif

    <!-- Quick Stats -->
    @if($vaccinations->isNotEmpty())
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <div class="text-sm text-gray-600 dark:text-gray-400">Total Vaccinations</div>
                <div class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $vaccinations->total() }}</div>
            </div>
            <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <div class="text-sm text-gray-600 dark:text-gray-400">Complete Series</div>
                <div class="mt-1 text-2xl font-bold text-green-600 dark:text-green-400">
                    {{ $vaccinations->filter(fn($v) => $v->dose_number >= $v->total_doses_required)->count() }}
                </div>
            </div>
            <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                <div class="text-sm text-gray-600 dark:text-gray-400">Pending Doses</div>
                <div class="mt-1 text-2xl font-bold text-blue-600 dark:text-blue-400">
                    {{ $vaccinations->filter(fn($v) => $v->next_due_date !== null)->count() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
