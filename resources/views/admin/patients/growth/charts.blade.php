@extends('layouts.admin')

@section('title', 'Growth Charts - ' . $patient->first_name . ' ' . $patient->last_name)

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
                Growth Charts - {{ $patient->first_name }} {{ $patient->last_name }}
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                WHO Growth Standards for {{ $patient->gender === 'male' ? 'Boys' : 'Girls' }} • {{ $patient->date_of_birth->age }} years old
            </p>
        </div>
        <a href="{{ route('admin.patients.growth.create', $patient) }}" class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Measurement
        </a>
    </div>

    @if($patient->growthRecords->count() > 0)
        <!-- Chart Cards -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Weight-for-Age -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Weight-for-Age</h3>
                <canvas id="weightChart" class="w-full"></canvas>
            </div>

            <!-- Height-for-Age -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Height-for-Age</h3>
                <canvas id="heightChart" class="w-full"></canvas>
            </div>

            <!-- BMI-for-Age -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">BMI-for-Age</h3>
                <canvas id="bmiChart" class="w-full"></canvas>
            </div>

            <!-- Head Circumference (if applicable) -->
            @if($patient->growthRecords->where('head_circumference', '!=', null)->count() > 0)
                <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Head Circumference-for-Age</h3>
                    <canvas id="headCircChart" class="w-full"></canvas>
                </div>
            @endif
        </div>

        <!-- Data Table -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Measurement History</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-700 dark:text-gray-300">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-700 dark:text-gray-300">Age</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-700 dark:text-gray-300">Weight (kg)</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-700 dark:text-gray-300">Height (cm)</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-700 dark:text-gray-300">BMI</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-700 dark:text-gray-300">Head (cm)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($patient->growthRecords->sortByDesc('measurement_date') as $record)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-white">
                                    {{ $record->measurement_date->format('M d, Y') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $record->measurement_date->diffInMonths($patient->date_of_birth) }} mo
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-white">
                                    {{ $record->weight ?? '-' }}
                                    @if($record->weight_for_age_percentile)
                                        <span class="text-xs text-gray-500">({{ $record->weight_for_age_percentile }}%ile)</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-white">
                                    {{ $record->height ?? '-' }}
                                    @if($record->height_for_age_percentile)
                                        <span class="text-xs text-gray-500">({{ $record->height_for_age_percentile }}%ile)</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-white">
                                    {{ $record->bmi ?? '-' }}
                                    @if($record->bmi_for_age_percentile)
                                        <span class="text-xs text-gray-500">({{ $record->bmi_for_age_percentile }}%ile)</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-900 dark:text-white">
                                    {{ $record->head_circumference ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="rounded-lg bg-white p-12 text-center shadow dark:bg-gray-800">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No growth records</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Start tracking growth by adding measurements.</p>
            <div class="mt-6">
                <a href="{{ route('admin.patients.growth.create', $patient) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add First Measurement
                </a>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    @if($patient->growthRecords->count() > 0)
        const growthData = @json($patient->growthRecords->sortBy('measurement_date')->values());
        const birthDate = new Date('{{ $patient->date_of_birth->format('Y-m-d') }}');

        // Calculate age in months for each record
        const labels = growthData.map(record => {
            const recordDate = new Date(record.measurement_date);
            const months = Math.floor((recordDate - birthDate) / (1000 * 60 * 60 * 24 * 30.44));
            return months;
        });

        // Chart configuration
        const chartOptions = {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Age (months)'
                    }
                },
                y: {
                    beginAtZero: false
                }
            }
        };

        // Weight Chart
        new Chart(document.getElementById('weightChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: growthData.map(r => r.weight),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    ...chartOptions.scales,
                    y: {
                        ...chartOptions.scales.y,
                        title: {
                            display: true,
                            text: 'Weight (kg)'
                        }
                    }
                }
            }
        });

        // Height Chart
        new Chart(document.getElementById('heightChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Height (cm)',
                    data: growthData.map(r => r.height),
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.3
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    ...chartOptions.scales,
                    y: {
                        ...chartOptions.scales.y,
                        title: {
                            display: true,
                            text: 'Height (cm)'
                        }
                    }
                }
            }
        });

        // BMI Chart
        new Chart(document.getElementById('bmiChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'BMI',
                    data: growthData.map(r => r.bmi),
                    borderColor: 'rgb(168, 85, 247)',
                    backgroundColor: 'rgba(168, 85, 247, 0.1)',
                    tension: 0.3
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    ...chartOptions.scales,
                    y: {
                        ...chartOptions.scales.y,
                        title: {
                            display: true,
                            text: 'BMI'
                        }
                    }
                }
            }
        });

        // Head Circumference Chart (if data exists)
        @if($patient->growthRecords->where('head_circumference', '!=', null)->count() > 0)
            new Chart(document.getElementById('headCircChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Head Circumference (cm)',
                        data: growthData.map(r => r.head_circumference),
                        borderColor: 'rgb(249, 115, 22)',
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        tension: 0.3
                    }]
                },
                options: {
                    ...chartOptions,
                    scales: {
                        ...chartOptions.scales,
                        y: {
                            ...chartOptions.scales.y,
                            title: {
                                display: true,
                                text: 'Head Circumference (cm)'
                            }
                        }
                    }
                }
            });
        @endif
    @endif
</script>
@endpush
@endsection
