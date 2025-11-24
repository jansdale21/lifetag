@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Finished Consultations</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">View completed consultations</p>
            </div>
            <a href="{{ route('admin.kiosk.queue') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Queue
            </a>
        </div>

        <!-- Date Filter Form -->
        <form method="GET" action="{{ route('admin.kiosk.finished') }}" class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
            <div class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[200px]">
                    <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Start Date
                    </label>
                    <input type="date" 
                           id="start_date" 
                           name="start_date" 
                           value="{{ $startDate }}" 
                           max="{{ today()->toDateString() }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>
                <div class="flex-1 min-w-[200px]">
                    <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        End Date
                    </label>
                    <input type="date" 
                           id="end_date" 
                           name="end_date" 
                           value="{{ $endDate }}" 
                           max="{{ today()->toDateString() }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>
                <div class="flex gap-2">
                    <button type="submit" 
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-md flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Filter
                    </button>
                    <button type="button" 
                            onclick="resetDates()" 
                            class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors shadow-md flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </button>
                </div>
            </div>
            
            <!-- Quick Date Buttons -->
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" onclick="setDateRange('today')" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors">
                    Today
                </button>
                <button type="button" onclick="setDateRange('yesterday')" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors">
                    Yesterday
                </button>
                <button type="button" onclick="setDateRange('week')" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors">
                    Last 7 Days
                </button>
                <button type="button" onclick="setDateRange('month')" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors">
                    Last 30 Days
                </button>
                <button type="button" onclick="setDateRange('thisMonth')" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors">
                    This Month
                </button>
            </div>
        </form>
    </div>

    <!-- Summary Card -->
    <div class="mb-6 bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold">Total Completed</h2>
                <p class="text-green-100 mt-1">
                    @if($startDate === $endDate)
                        {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }}
                    @else
                        {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                    @endif
                </p>
            </div>
            <div class="text-right">
                <div class="text-5xl font-bold">{{ $finishedVisits->count() }}</div>
                <div class="text-green-100">Visits</div>
            </div>
        </div>
    </div>

    <!-- Finished Consultations List -->
    @if($finishedVisits->count() > 0)
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Completed Consultations ({{ $finishedVisits->count() }})
            </h2>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($finishedVisits as $visit)
                <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg border-2 border-green-300 dark:border-green-700 hover:border-green-500 dark:hover:border-green-500 transition-colors">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-start gap-4">
                                <!-- Patient Avatar -->
                                <div class="flex-shrink-0">
                                    <div class="w-16 h-16 bg-green-200 dark:bg-green-800 rounded-full flex items-center justify-center">
                                        <svg class="w-8 h-8 text-green-700 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Patient Info -->
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-900 dark:text-white text-lg">
                                        {{ $visit->patient->first_name }} {{ $visit->patient->last_name }}
                                    </h3>
                                    
                                    <div class="mt-2 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 text-sm text-gray-600 dark:text-gray-400">
                                        <!-- Visit Type -->
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                            </svg>
                                            <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $visit->visit_type)) }}</span>
                                        </div>

                                        <!-- Age -->
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <span>Age: {{ \Carbon\Carbon::parse($visit->patient->date_of_birth)->age }} years</span>
                                        </div>

                                        <!-- Check-in Time -->
                                        @if($visit->check_in_time)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                            </svg>
                                            <span>Checked in: {{ \Carbon\Carbon::parse($visit->check_in_time)->format('g:i A') }}</span>
                                        </div>
                                        @endif

                                        <!-- Appointment Slot -->
                                        @if($visit->appointment && $visit->appointment->appointmentSlot)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span>
                                                {{ \Carbon\Carbon::parse($visit->appointment->appointmentSlot->start_time)->format('g:i A') }} - 
                                                {{ \Carbon\Carbon::parse($visit->appointment->appointmentSlot->end_time)->format('g:i A') }}
                                            </span>
                                        </div>
                                        @else
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                            </svg>
                                            <span class="text-orange-600 dark:text-orange-400 font-medium">Walk-in</span>
                                        </div>
                                        @endif

                                        <!-- Completed Time -->
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <span class="text-green-600 dark:text-green-400 font-medium">
                                                Completed: {{ $visit->updated_at->format('g:i A') }}
                                            </span>
                                        </div>

                                        <!-- Vitals -->
                                        @if($visit->vitalSigns->count() > 0)
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                            </svg>
                                            <span class="text-blue-600 dark:text-blue-400">Vitals recorded</span>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Chief Complaint -->
                                    @if($visit->chief_complaint)
                                    <div class="mt-3 p-2 bg-yellow-50 dark:bg-yellow-900/20 rounded border border-yellow-200 dark:border-yellow-800">
                                        <div class="flex items-start gap-2 text-sm">
                                            <svg class="w-4 h-4 mt-0.5 text-yellow-600 dark:text-yellow-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                            <div>
                                                <span class="font-medium text-yellow-800 dark:text-yellow-300">Chief Complaint:</span>
                                                <span class="text-yellow-700 dark:text-yellow-400"> {{ $visit->chief_complaint }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col gap-2 ml-4">
                            <a href="{{ route('admin.patients.visits.show', [$visit->patient, $visit]) }}" 
                               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                                View Details
                            </a>
                            <a href="{{ route('admin.patients.show', $visit->patient->id) }}" 
                               class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors text-center">
                                Patient Record
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">No Completed Consultations</h3>
        <p class="text-gray-600 dark:text-gray-400">
            @if($startDate === $endDate)
                No finished consultations found for {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }}.
            @else
                No finished consultations found between {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} and {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}.
            @endif
        </p>
    </div>
    @endif
</div>

<script>
function setDateRange(range) {
    const today = new Date();
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    let startDate, endDate;
    
    switch(range) {
        case 'today':
            startDate = endDate = formatDate(today);
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            startDate = endDate = formatDate(yesterday);
            break;
        case 'week':
            const weekAgo = new Date(today);
            weekAgo.setDate(weekAgo.getDate() - 6);
            startDate = formatDate(weekAgo);
            endDate = formatDate(today);
            break;
        case 'month':
            const monthAgo = new Date(today);
            monthAgo.setDate(monthAgo.getDate() - 29);
            startDate = formatDate(monthAgo);
            endDate = formatDate(today);
            break;
        case 'thisMonth':
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            startDate = formatDate(firstDay);
            endDate = formatDate(today);
            break;
    }
    
    startDateInput.value = startDate;
    endDateInput.value = endDate;
    
    // Auto-submit the form
    startDateInput.form.submit();
}

function resetDates() {
    const today = formatDate(new Date());
    document.getElementById('start_date').value = today;
    document.getElementById('end_date').value = today;
    document.getElementById('start_date').form.submit();
}

function formatDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

// Validate that end date is not before start date
document.getElementById('end_date').addEventListener('change', function() {
    const startDate = new Date(document.getElementById('start_date').value);
    const endDate = new Date(this.value);
    
    if (endDate < startDate) {
        alert('End date cannot be before start date');
        this.value = document.getElementById('start_date').value;
    }
});

document.getElementById('start_date').addEventListener('change', function() {
    const startDate = new Date(this.value);
    const endDate = new Date(document.getElementById('end_date').value);
    
    if (endDate < startDate) {
        document.getElementById('end_date').value = this.value;
    }
});
</script>
@endsection
