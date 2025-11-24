@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Patient Queue Dashboard</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Manage patients waiting for consultation</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.kiosk.finished') }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Finished Consultations
            </a>
            <a href="{{ route('admin.visits.trashed') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Trash
            </a>
        </div>
    </div>

    <!-- Current Slot Info -->
    @if($currentSlot)
    <div class="mb-6 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold">Current Time Slot</h2>
                <p class="text-purple-100 mt-1">
                    {{ \Carbon\Carbon::parse($currentSlot->start_time)->format('g:i A') }} - 
                    {{ \Carbon\Carbon::parse($currentSlot->end_time)->format('g:i A') }}
                </p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold">{{ $currentSlot->getBookedCount(now()->format('Y-m-d')) }}/{{ $currentSlot->max_capacity }}</div>
                <div class="text-purple-100">Patients</div>
            </div>
        </div>
    </div>
    @else
    <div class="mb-6 bg-yellow-100 dark:bg-yellow-900/20 border border-yellow-300 dark:border-yellow-800 rounded-lg p-4">
        <p class="text-yellow-800 dark:text-yellow-300">⚠️ No active appointment slot at this time</p>
    </div>
    @endif

    <!-- Capacity Warning and Available Slots -->
    @if($currentSlotFull && $availableSlots->count() > 0)
    <div class="mb-6 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg p-6 text-white shadow-lg">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-xl font-bold mb-2">⚠️ Maximum Capacity Reached</h3>
                <p class="text-orange-100 mb-4">
                    The current time slot ({{ \Carbon\Carbon::parse($currentSlot->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($currentSlot->end_time)->format('g:i A') }}) 
                    is at full capacity ({{ $currentSlot->getBookedCount(now()->format('Y-m-d')) }}/{{ $currentSlot->max_capacity }} patients).
                </p>
                
                <div class="bg-white/10 rounded-lg p-4 backdrop-blur-sm">
                    <h4 class="font-semibold text-lg mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Available Time Slots for Today:
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($availableSlots as $slotData)
                        <div class="bg-white/20 rounded-lg p-3 hover:bg-white/30 transition-colors">
                            <div class="font-semibold text-lg">
                                {{ \Carbon\Carbon::parse($slotData['slot']->start_time)->format('g:i A') }} - 
                                {{ \Carbon\Carbon::parse($slotData['slot']->end_time)->format('g:i A') }}
                            </div>
                            <div class="flex items-center justify-between mt-2 text-sm">
                                <span class="text-orange-100">Available:</span>
                                <span class="font-bold text-lg">{{ $slotData['available'] }}/{{ $slotData['slot']->max_capacity }}</span>
                            </div>
                            <div class="mt-2 bg-white/20 rounded-full h-2 overflow-hidden">
                                <div class="bg-green-300 h-full transition-all" style="width: {{ 100 - $slotData['percentage'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <p class="mt-4 text-sm text-orange-100">
                        💡 <strong>Suggestion:</strong> Patients can check in for any of the available time slots above, or schedule an appointment for a preferred time.
                    </p>
                </div>
            </div>
        </div>
    </div>
    @elseif($currentSlotFull && $availableSlots->count() === 0)
    <div class="mb-6 bg-gradient-to-r from-red-500 to-red-600 rounded-lg p-6 text-white shadow-lg">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-xl font-bold mb-2">🚫 All Time Slots Full for Today</h3>
                <p class="text-red-100">
                    All available time slots for today have reached maximum capacity. Please schedule an appointment for another day.
                </p>
            </div>
        </div>
    </div>
    @endif

    <!-- In-Progress Section (Fullwidth) -->
    @if($inProgressVisits->count() > 0)
    <div class="mb-6 bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                In Consultation ({{ $inProgressVisits->count() }})
            </h2>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($inProgressVisits as $visit)
                <div class="p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg border-2 border-purple-300 dark:border-purple-700">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="font-semibold text-gray-900 dark:text-white text-lg">
                                {{ $visit->patient->first_name }} {{ $visit->patient->last_name }}
                            </h3>
                            <div class="mt-2 space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Started: {{ $visit->updated_at->format('g:i A') }}
                                </div>
                                <div class="flex items-center gap-2 text-purple-600 dark:text-purple-400 font-medium">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    In Progress
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.visits.quick-edit', $visit->id) }}" 
                               class="px-3 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                Resume
                            </a>
                            <form id="remove-progress-{{ $visit->id }}" method="POST" action="{{ route('admin.patients.visits.destroy', [$visit->patient_id, $visit->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="showConfirmModal('remove-progress-{{ $visit->id }}', 'Remove from queue?', 'This will move the consultation to trash.', 'red')" 
                                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Queue Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Checked-in Appointments -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Appointments ({{ $checkedInAppointments->count() }})
                </h2>
            </div>
            <div class="p-4">
                @forelse($checkedInAppointments as $appointment)
                <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 dark:text-white">
                                {{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}
                            </h3>
                            <div class="mt-2 space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    @if($appointment->appointmentSlot)
                                        {{ \Carbon\Carbon::parse($appointment->appointmentSlot->start_time)->format('g:i A') }} - 
                                        {{ \Carbon\Carbon::parse($appointment->appointmentSlot->end_time)->format('g:i A') }}
                                    @else
                                        No slot assigned
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Age: {{ \Carbon\Carbon::parse($appointment->patient->date_of_birth)->age }} years
                                </div>
                                @if($appointment->notes)
                                <div class="flex items-start gap-2">
                                    <svg class="w-4 h-4 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span>{{ $appointment->notes }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="ml-4 flex gap-2">
                            <a href="{{ route('admin.visits.create', $appointment->patient_id) }}" 
                               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Start
                            </a>
                            <form id="remove-appointment-{{ $appointment->id }}" method="POST" action="{{ route('admin.appointments.update-status', $appointment->id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="cancelled">
                                <input type="hidden" name="cancellation_reason" value="Removed from queue by staff">
                                <button type="button" onclick="showConfirmModal('remove-appointment-{{ $appointment->id }}', 'Remove from queue?', 'This will cancel the appointment and free up the slot.', 'orange')" 
                                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p>No appointments checked in</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Walk-in Patients -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Walk-ins ({{ $walkInVisits->count() }})
                </h2>
            </div>
            <div class="p-4">
                @forelse($walkInVisits as $visit)
                <div class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 dark:text-white">
                                {{ $visit->patient->first_name }} {{ $visit->patient->last_name }}
                            </h3>
                            <div class="mt-2 space-y-1 text-sm text-gray-600 dark:text-gray-400">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Checked in: {{ \Carbon\Carbon::parse($visit->visit_date)->format('g:i A') }}
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Age: {{ \Carbon\Carbon::parse($visit->patient->date_of_birth)->age }} years
                                </div>
                                @if($visit->chief_complaint)
                                <div class="flex items-start gap-2">
                                    <svg class="w-4 h-4 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span>{{ $visit->chief_complaint }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="ml-4 flex gap-2">
                            <a href="{{ route('admin.visits.quick-edit', $visit->id) }}" 
                               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                                Start
                            </a>
                            <form id="remove-visit-{{ $visit->id }}" method="POST" action="{{ route('admin.patients.visits.destroy', [$visit->patient_id, $visit->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="showConfirmModal('remove-visit-{{ $visit->id }}', 'Remove from queue?', 'This will move the visit to trash.', 'orange')" 
                                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <p>No walk-in patients checked in</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Today's Slot Capacity Overview -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Today's Appointment Slots
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($slotsWithCapacity as $slotData)
                <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-900 dark:text-white">
                            {{ \Carbon\Carbon::parse($slotData['slot']->start_time)->format('g:i A') }} - 
                            {{ \Carbon\Carbon::parse($slotData['slot']->end_time)->format('g:i A') }}
                        </h3>
                        @if($slotData['is_full'])
                        <span class="px-2 py-1 bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 text-xs font-medium rounded">
                            FULL
                        </span>
                        @elseif($slotData['percentage'] >= 80)
                        <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300 text-xs font-medium rounded">
                            ALMOST FULL
                        </span>
                        @else
                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300 text-xs font-medium rounded">
                            AVAILABLE
                        </span>
                        @endif
                    </div>
                    <div class="mb-2">
                        <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400 mb-1">
                            <span>{{ $slotData['booked'] }}/{{ $slotData['slot']->max_capacity }} patients</span>
                            <span>{{ $slotData['available'] }} available</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2.5 overflow-hidden">
                            <div class="h-2.5 rounded-full transition-all {{ $slotData['is_full'] ? 'bg-red-600' : ($slotData['percentage'] >= 80 ? 'bg-yellow-500' : 'bg-green-500') }}" 
                                 style="width: {{ $slotData['percentage'] }}%"></div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8 text-gray-500 dark:text-gray-400">
                    <p>No appointment slots configured for today</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-6 flex gap-4">
        <a href="{{ route('admin.kiosk.checkin') }}" 
           class="inline-flex items-center px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path>
            </svg>
            Back to Kiosk Check-in
        </a>
        <a href="{{ route('admin.appointment-slots.index') }}" 
           class="inline-flex items-center px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Manage Appointment Slots
        </a>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirm-modal" class="fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 id="confirm-modal-title" class="text-lg font-semibold text-gray-900 dark:text-white">Confirm Action</h3>
                <button type="button" onclick="closeConfirmModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <p id="confirm-modal-message" class="text-sm text-gray-600 dark:text-gray-400 mb-6">
                Are you sure you want to proceed?
            </p>
            
            <div class="flex gap-3">
                <button 
                    type="button" 
                    onclick="closeConfirmModal()"
                    class="flex-1 px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg transition font-medium"
                >
                    Cancel
                </button>
                <button 
                    type="button"
                    id="confirm-modal-submit"
                    onclick="submitConfirmForm()"
                    class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg transition text-white font-medium"
                >
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Auto-refresh with AJAX polling -->
<script>
    let currentFormId = null;
    let lastQueueData = {
        checked_in_appointments: {{ $checkedInAppointments->count() }},
        walk_ins: {{ $walkInVisits->count() }},
        in_progress: {{ $inProgressVisits->count() }},
        total_queue: {{ $checkedInAppointments->count() + $walkInVisits->count() }}
    };
    
    function showConfirmModal(formId, title, message, color = 'blue') {
        currentFormId = formId;
        const modal = document.getElementById('confirm-modal');
        const modalTitle = document.getElementById('confirm-modal-title');
        const modalMessage = document.getElementById('confirm-modal-message');
        const submitBtn = document.getElementById('confirm-modal-submit');
        
        modalTitle.textContent = title;
        modalMessage.textContent = message;
        
        // Remove existing color classes
        submitBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'bg-red-600', 'hover:bg-red-700', 'bg-orange-600', 'hover:bg-orange-700', 'bg-green-600', 'hover:bg-green-700');
        
        // Add new color classes based on action type
        if (color === 'red') {
            submitBtn.classList.add('bg-red-600', 'hover:bg-red-700');
        } else if (color === 'orange') {
            submitBtn.classList.add('bg-orange-600', 'hover:bg-orange-700');
        } else if (color === 'green') {
            submitBtn.classList.add('bg-green-600', 'hover:bg-green-700');
        } else {
            submitBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
        }
        
        modal.classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirm-modal').classList.add('hidden');
        currentFormId = null;
    }

    function submitConfirmForm() {
        if (currentFormId) {
            document.getElementById(currentFormId).submit();
        }
        closeConfirmModal();
    }

    // Close modal on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeConfirmModal();
        }
    });
    
    function checkForQueueChanges() {
        fetch('{{ route('admin.kiosk.queue.count') }}')
            .then(response => response.json())
            .then(data => {
                // Check if any counts changed
                const hasChanges = 
                    data.checked_in_appointments !== lastQueueData.checked_in_appointments ||
                    data.walk_ins !== lastQueueData.walk_ins ||
                    data.in_progress !== lastQueueData.in_progress;
                
                if (hasChanges) {
                    const changes = [];
                    if (data.checked_in_appointments > lastQueueData.checked_in_appointments) {
                        changes.push(`${data.checked_in_appointments - lastQueueData.checked_in_appointments} new check-in(s)`);
                    }
                    if (data.walk_ins > lastQueueData.walk_ins) {
                        changes.push(`${data.walk_ins - lastQueueData.walk_ins} new walk-in(s)`);
                    }
                    if (data.in_progress !== lastQueueData.in_progress) {
                        changes.push(`consultation status changed`);
                    }
                    
                    // Show notification
                    showQueueNotification(`Queue updated: ${changes.join(', ')}`, 'info');
                    
                    // Reload page after 2 seconds
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                }
                
                lastQueueData = data;
            })
            .catch(error => console.error('Error checking queue:', error));
    }
    
    function showQueueNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 rounded-lg p-4 shadow-lg ${
            type === 'info' ? 'bg-blue-500' : 'bg-green-500'
        } text-white max-w-sm animate-fade-in`;
        notification.innerHTML = `
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
                <span class="font-medium">${message}</span>
            </div>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 4000);
    }
    
    // Poll every 3 seconds (more frequent for queue)
    setInterval(checkForQueueChanges, 3000);
</script>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
</style>
@endsection
