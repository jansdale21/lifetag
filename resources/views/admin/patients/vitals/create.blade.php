@extends('layouts.admin')

@section('title', 'Record Vital Signs - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.patients.show', $patient) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Patient
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Record Vital Signs</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">{{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->date_of_birth->age }} years old</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form action="{{ route('admin.patients.vitals.store', $patient) }}" method="POST">
            @csrf

            <!-- Measurement Date & Time -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Measurement Time</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="measurement_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Date <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="measurement_date" 
                               id="measurement_date"
                               value="{{ old('measurement_date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('measurement_date') border-red-500 @enderror"
                               required>
                        @error('measurement_date')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="measurement_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Time <span class="text-red-500">*</span>
                        </label>
                        <input type="time" 
                               name="measurement_time" 
                               id="measurement_time"
                               value="{{ old('measurement_time', date('H:i')) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('measurement_time') border-red-500 @enderror"
                               required>
                        @error('measurement_time')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Vital Signs -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Vital Signs Measurements</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Temperature -->
                    <div>
                        <label for="temperature" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Temperature (°C)
                        </label>
                        <input type="number" 
                               name="temperature" 
                               id="temperature"
                               step="0.1"
                               min="30"
                               max="45"
                               placeholder="36.5"
                               value="{{ old('temperature') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('temperature') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Normal: 36.1-37.2°C, Fever: ≥37.5°C</p>
                        @error('temperature')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Pulse Rate -->
                    <div>
                        <label for="pulse_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Pulse Rate (bpm)
                        </label>
                        <input type="number" 
                               name="pulse_rate" 
                               id="pulse_rate"
                               min="30"
                               max="250"
                               placeholder="80"
                               value="{{ old('pulse_rate') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('pulse_rate') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Infants: 100-160, Children: 70-120, Teens: 60-100</p>
                        @error('pulse_rate')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Respiratory Rate -->
                    <div>
                        <label for="respiratory_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Respiratory Rate (/min)
                        </label>
                        <input type="number" 
                               name="respiratory_rate" 
                               id="respiratory_rate"
                               min="5"
                               max="100"
                               placeholder="18"
                               value="{{ old('respiratory_rate') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('respiratory_rate') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Infants: 30-60, Children: 20-30, Teens: 12-20</p>
                        @error('respiratory_rate')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Blood Pressure -->
                    <div>
                        <label for="blood_pressure" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Blood Pressure <span class="text-xs text-gray-500">(for older children)</span>
                        </label>
                        <input type="text" 
                               name="blood_pressure" 
                               id="blood_pressure"
                               placeholder="120/80"
                               value="{{ old('blood_pressure') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('blood_pressure') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Format: systolic/diastolic (e.g., 120/80)</p>
                        @error('blood_pressure')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Oxygen Saturation -->
                    <div class="md:col-span-2">
                        <label for="oxygen_saturation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Oxygen Saturation (SpO₂ %)
                        </label>
                        <input type="number" 
                               name="oxygen_saturation" 
                               id="oxygen_saturation"
                               min="50"
                               max="100"
                               placeholder="98"
                               value="{{ old('oxygen_saturation') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('oxygen_saturation') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-gray-500">Normal: 95-100%, Optional for respiratory cases</p>
                        @error('oxygen_saturation')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Notes / Observations
                </label>
                <textarea name="notes" 
                          id="notes"
                          rows="3"
                          placeholder="Any relevant observations or context"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Link to Visit (Optional) -->
            @if(isset($visits) && $visits->isNotEmpty())
            <div class="mb-6">
                <label for="visit_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Link to Visit (Optional)
                </label>
                <select name="visit_id" 
                        id="visit_id"
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <option value="">-- Select Visit --</option>
                    @foreach($visits as $visit)
                        <option value="{{ $visit->id }}" {{ old('visit_id') == $visit->id ? 'selected' : '' }}>
                            {{ $visit->visit_date->format('M d, Y') }} - {{ $visit->visit_type }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif

            <!-- Form Actions -->
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    Save Vital Signs
                </button>
                <a href="{{ route('admin.patients.show', $patient) }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Reference Ranges Card -->
    <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800 p-4 mt-6">
        <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-300 mb-2">📊 Pediatric Reference Ranges</h3>
        <div class="text-xs text-blue-800 dark:text-blue-400 space-y-1">
            <p><strong>Newborn (0-3mo):</strong> HR 100-160, RR 30-60</p>
            <p><strong>Infant (3-12mo):</strong> HR 100-150, RR 25-40</p>
            <p><strong>Toddler (1-3y):</strong> HR 90-140, RR 20-30</p>
            <p><strong>Preschool (3-6y):</strong> HR 80-120, RR 20-25</p>
            <p><strong>School Age (6-12y):</strong> HR 70-110, RR 18-22</p>
            <p><strong>Adolescent (12+y):</strong> HR 60-100, RR 12-20</p>
        </div>
    </div>
</div>
@endsection
