@extends('layouts.admin')

@section('title', 'Record Patient Visit - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <div class="mb-6">
        <a href="{{ route('admin.patients.show', $patient) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Patient
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Record Patient Visit</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">
            {{ $patient->first_name }} {{ $patient->last_name }} • 
            {{ $patient->date_of_birth->age }} years old • 
            {{ $patient->sex === 'male' ? 'Male' : 'Female' }}
        </p>
    </div>

    <form action="{{ route('admin.visits.store', $patient) }}" method="POST" class="space-y-6" onsubmit="return validateVisitForm()">
        @csrf

        <!-- Validation Alerts -->
        <div id="validation-alerts" class="hidden bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
            <div class="flex">
                <svg class="h-5 w-5 text-yellow-600 dark:text-yellow-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200 mb-2">Data Quality Warnings</h3>
                    <ul id="validation-list" class="list-disc list-inside text-sm text-yellow-700 dark:text-yellow-300 space-y-1"></ul>
                    <p class="mt-2 text-xs text-yellow-600 dark:text-yellow-400">These are warnings, not errors. You can still save the visit.</p>
                </div>
            </div>
        </div>

        <!-- 1. VISIT BASICS -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="h-6 w-6 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Visit Information
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="visit_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Visit Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="visit_date" 
                           id="visit_date"
                           value="{{ old('visit_date', date('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('visit_date') border-red-500 @enderror"
                           required>
                    @error('visit_date')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="visit_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Visit Type <span class="text-red-500">*</span>
                    </label>
                    <select name="visit_type" 
                            id="visit_type"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('visit_type') border-red-500 @enderror"
                            required>
                        <option value="">Select type...</option>
                        <option value="checkup" {{ old('visit_type') == 'checkup' ? 'selected' : '' }}>Regular Checkup</option>
                        <option value="sick_visit" {{ old('visit_type') == 'sick_visit' ? 'selected' : '' }}>Sick Visit</option>
                        <option value="vaccination" {{ old('visit_type') == 'vaccination' ? 'selected' : '' }}>Vaccination</option>
                        <option value="follow_up" {{ old('visit_type') == 'follow_up' ? 'selected' : '' }}>Follow-up</option>
                        <option value="consultation" {{ old('visit_type') == 'consultation' ? 'selected' : '' }}>Consultation</option>
                    </select>
                    @error('visit_type')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="check_in_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Time
                    </label>
                    <input type="time" 
                           name="check_in_time" 
                           id="check_in_time"
                           value="{{ old('check_in_time', date('H:i')) }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>
            </div>

            <div class="mt-4">
                <label for="chief_complaint_ids" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Chief Complaints / Reasons for Visit
                </label>
                
                <!-- Search/filter input for chief complaints -->
                <input type="text" 
                       id="complaint_search"
                       placeholder="🔍 Type to search complaints (e.g., 'fever', 'cough', 'rash')..."
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white mb-2"
                       onkeyup="filterComplaints()">
                
                <!-- Multi-select dropdown for common complaints (scrollable list) -->
                <select name="chief_complaint_ids[]" 
                        id="chief_complaint_ids"
                        multiple
                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white mb-2"
                        size="8"
                        onchange="populateComplaintText()">
                    @foreach($chiefComplaints as $complaint)
                        <option value="{{ $complaint->id }}" 
                                data-complaint="{{ $complaint->complaint }}"
                                data-search="{{ strtolower($complaint->complaint . ' ' . $complaint->category) }}"
                                class="complaint-option"
                                {{ in_array($complaint->id, old('chief_complaint_ids', [])) ? 'selected' : '' }}>
                            {{ $complaint->complaint }}@if($complaint->category) ({{ $complaint->category }})@endif
                        </option>
                    @endforeach
                </select>
                <p class="mb-3 text-xs text-gray-500 dark:text-gray-400">💡 Hold Ctrl (Windows) or Cmd (Mac) to select multiple complaints. Use search box to filter.</p>
                
                <!-- Free-text area for custom reason -->
                <textarea name="reason" 
                          id="reason"
                          rows="2"
                          placeholder="Or enter custom reason for visit..."
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('reason') }}</textarea>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Select from common complaints above, or type a custom reason</p>
            </div>
        </div>

        <!-- 2. VITALS & MEASUREMENTS (Combined) -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="h-6 w-6 mr-2 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Vital Signs & Growth
            </h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                <!-- Temperature -->
                <div>
                    <label for="temperature" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Temperature (°C)
                    </label>
                    <input type="number" 
                           name="temperature" 
                           id="temperature"
                           step="0.1"
                           placeholder="e.g., 36.5"
                           value="{{ old('temperature') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    <p class="mt-1 text-xs text-gray-500">Normal: 36-37°C</p>
                </div>

                <!-- Weight -->
                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Weight (kg)
                    </label>
                    <input type="number" 
                           name="weight" 
                           id="weight"
                           step="0.1"
                           placeholder="12.5"
                           value="{{ old('weight') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Height -->
                <div>
                    <label for="height" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Height (cm)
                    </label>
                    <input type="number" 
                           name="height" 
                           id="height"
                           step="0.1"
                           placeholder="85.0"
                           value="{{ old('height') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Head Circumference (for infants) -->
                <div>
                    <label for="head_circumference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Head (cm) <span class="text-xs text-gray-500">infants</span>
                    </label>
                    <input type="number" 
                           name="head_circumference" 
                           id="head_circumference"
                           step="0.1"
                           placeholder="42.0"
                           value="{{ old('head_circumference') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Pulse -->
                <div>
                    <label for="pulse_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Pulse (bpm)
                    </label>
                    <input type="number" 
                           name="pulse_rate" 
                           id="pulse_rate"
                           placeholder="80"
                           value="{{ old('pulse_rate') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Respiratory Rate -->
                <div>
                    <label for="respiratory_rate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        RR (/min)
                    </label>
                    <input type="number" 
                           name="respiratory_rate" 
                           id="respiratory_rate"
                           placeholder="18"
                           value="{{ old('respiratory_rate') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>

                <!-- Blood Pressure -->
                <div>
                    <label for="blood_pressure" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        BP <span class="text-xs text-gray-500">older kids</span>
                    </label>
                    <input type="text" 
                           name="blood_pressure" 
                           id="blood_pressure"
                           placeholder="120/80"
                           value="{{ old('blood_pressure') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>

                <!-- O2 Saturation -->
                <div>
                    <label for="oxygen_saturation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        SpO₂ (%)
                    </label>
                    <input type="number" 
                           name="oxygen_saturation" 
                           id="oxygen_saturation"
                           placeholder="98"
                           value="{{ old('oxygen_saturation') }}"
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                </div>
            </div>
        </div>

        <!-- 3. EXAMINATION & DIAGNOSIS -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="h-6 w-6 mr-2 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Examination & Diagnosis
            </h2>

            <div class="space-y-4">
                <div>
                    <label for="physical_exam" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Physical Examination Findings
                    </label>
                    <textarea name="physical_exam" 
                              id="physical_exam"
                              rows="3"
                              placeholder="General appearance, skin, HEENT, lungs, heart, abdomen, etc."
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('physical_exam') }}</textarea>
                </div>

                <div>
                    <label for="diagnosis_code_ids" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Diagnoses (ICD-10 Codes)
                    </label>
                    
                    <!-- Search/filter input for diagnosis codes -->
                    <input type="text" 
                           id="diagnosis_search"
                           placeholder="🔍 Type to search diagnosis codes (e.g., 'fever', 'J06', 'respiratory')..."
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white mb-2"
                           onkeyup="filterDiagnosisCodes()">
                    
                    <!-- Multi-select dropdown for diagnosis codes (scrollable list) -->
                    <select name="diagnosis_code_ids[]" 
                            id="diagnosis_code_ids"
                            multiple
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white mb-2 font-mono text-sm"
                            size="8"
                            onchange="populateDiagnosisText()">
                        @foreach($diagnosisCodes as $code)
                            <option value="{{ $code->id }}" 
                                    data-code="{{ $code->icd10_code }}"
                                    data-description="{{ $code->short_description ?? $code->description }}"
                                    data-full="{{ $code->description }}"
                                    data-search="{{ strtolower($code->icd10_code . ' ' . $code->description . ' ' . $code->category) }}"
                                    class="diagnosis-option"
                                    {{ in_array($code->id, old('diagnosis_code_ids', [])) ? 'selected' : '' }}>
                                {{ $code->icd10_code }} - {{ $code->short_description ?? $code->description }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mb-3 text-xs text-gray-500 dark:text-gray-400">💡 Hold Ctrl (Windows) or Cmd (Mac) to select multiple diagnoses. Use search box to filter.</p>
                    
                    <!-- Free-text area for additional diagnosis notes -->
                    <label for="diagnosis" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 mt-4">
                        Additional Assessment / Clinical Notes
                    </label>
                    <textarea name="diagnosis" 
                              id="diagnosis"
                              rows="2"
                              placeholder="Additional notes, differential diagnoses, or custom assessment..."
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('diagnosis') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">📋 ICD-10 code is used for billing and insurance. Add custom notes here if needed.</p>
                </div>
            </div>
        </div>

        <!-- 4. TREATMENT PLAN -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                <svg class="h-6 w-6 mr-2 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                Treatment & Plan
            </h2>

            <div class="space-y-4">
                <div>
                    <label for="treatment_plan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Treatment & Recommendations
                    </label>
                    <textarea name="treatment_plan" 
                              id="treatment_plan"
                              rows="3"
                              placeholder="Medications prescribed, home care instructions, lifestyle advice, when to return..."
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('treatment_plan') }}</textarea>
                </div>

                <div>
                    <label for="follow_up_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Follow-up Instructions
                    </label>
                    <textarea name="follow_up_notes" 
                              id="follow_up_notes"
                              rows="2"
                              placeholder="Return in 1 week if symptoms persist, schedule next checkup in 6 months..."
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('follow_up_notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 5. ADDITIONAL NOTES (Optional) -->
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-3">Additional Notes (Optional)</h3>
            
            <div class="space-y-4">
                <div>
                    <label for="parent_concerns" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Parent's Concerns / Questions
                    </label>
                    <textarea name="parent_concerns" 
                              id="parent_concerns"
                              rows="2"
                              placeholder="Any specific concerns or questions raised by parents..."
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('parent_concerns') }}</textarea>
                </div>

                <div>
                    <label for="developmental_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Developmental / Behavioral Notes
                    </label>
                    <textarea name="developmental_notes" 
                              id="developmental_notes"
                              rows="2"
                              placeholder="Milestones, behavior, sleep patterns, feeding..."
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('developmental_notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 6. VACCINATIONS ADMINISTERED (Optional) -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="h-6 w-6 mr-2 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Vaccinations Administered
                </div>
                <span id="vaccine-counter" class="text-sm text-gray-500 dark:text-gray-400"></span>
            </h2>

            <div id="vaccinations-container" class="relative min-h-[100px]">
                <!-- Vaccination entries will be added here dynamically -->
                <div id="no-vaccines" class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <svg class="h-12 w-12 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <p>No vaccines added yet</p>
                </div>
            </div>

            <!-- Carousel Navigation -->
            <div id="vaccine-nav" class="hidden flex items-center justify-between mt-4">
                <button type="button" 
                        onclick="previousVaccine()" 
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors flex items-center">
                    <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Previous
                </button>
                <span id="vaccine-position" class="text-sm text-gray-600 dark:text-gray-400"></span>
                <button type="button" 
                        onclick="nextVaccine()" 
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors flex items-center">
                    Next
                    <svg class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <button type="button" 
                    onclick="addVaccination()" 
                    class="mt-4 px-4 py-2 bg-indigo-100 hover:bg-indigo-200 dark:bg-indigo-900/30 dark:hover:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 font-medium rounded-lg transition-colors flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Vaccine
            </button>

            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                💉 Leave empty if no vaccinations were given during this visit
            </p>
        </div>

        <!-- 7. PRESCRIPTIONS / MEDICATIONS (Optional) -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center justify-between">
                <div class="flex items-center">
                    <svg class="h-6 w-6 mr-2 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Prescriptions / Medications
                </div>
                <span id="prescription-counter" class="text-sm text-gray-500 dark:text-gray-400"></span>
            </h2>

            <div id="prescriptions-container" class="relative min-h-[100px]">
                <!-- Prescription entries will be added here dynamically -->
                <div id="no-prescriptions" class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <svg class="h-12 w-12 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <p>No medications added yet</p>
                </div>
            </div>

            <!-- Carousel Navigation -->
            <div id="prescription-nav" class="hidden flex items-center justify-between mt-4">
                <button type="button" 
                        onclick="previousPrescription()" 
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors flex items-center">
                    <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Previous
                </button>
                <span id="prescription-position" class="text-sm text-gray-600 dark:text-gray-400"></span>
                <button type="button" 
                        onclick="nextPrescription()" 
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg transition-colors flex items-center">
                    Next
                    <svg class="h-5 w-5 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <button type="button" 
                    onclick="addPrescription()" 
                    class="mt-4 px-4 py-2 bg-pink-100 hover:bg-pink-200 dark:bg-pink-900/30 dark:hover:bg-pink-900/50 text-pink-700 dark:text-pink-300 font-medium rounded-lg transition-colors flex items-center">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add Medication
            </button>

            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                💊 Leave empty if no medications were prescribed during this visit
            </p>
        </div>

        <!-- 8. FOLLOW-UP APPOINTMENT (Optional) -->
        <div class="bg-gradient-to-r from-teal-50 to-cyan-50 dark:from-teal-900/20 dark:to-cyan-900/20 rounded-lg border border-teal-200 dark:border-teal-700 p-6">
            <div class="flex items-start mb-4">
                <input type="checkbox" 
                       id="schedule_followup" 
                       name="schedule_followup" 
                       value="1"
                       onchange="toggleFollowup()"
                       class="mt-1 mr-3 h-5 w-5 text-teal-600 focus:ring-2 focus:ring-teal-500 rounded">
                <div class="flex-1">
                    <label for="schedule_followup" class="text-lg font-semibold text-gray-900 dark:text-white cursor-pointer flex items-center">
                        <svg class="h-6 w-6 mr-2 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Schedule Follow-up Appointment
                    </label>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Book the next appointment right now - no need to create it separately later
                    </p>
                </div>
            </div>

            <div id="followup-fields" class="hidden mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="followup_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Follow-up Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           name="followup_date" 
                           id="followup_date"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:text-white">
                </div>

                <div>
                    <label for="followup_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Time <span class="text-red-500">*</span>
                    </label>
                    <input type="time" 
                           name="followup_time" 
                           id="followup_time"
                           value="09:00"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:text-white">
                </div>

                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Quick Schedule
                    </label>
                    <div class="flex gap-2">
                        <button type="button" onclick="setFollowup(7)" class="px-3 py-2 text-xs bg-teal-100 hover:bg-teal-200 dark:bg-teal-900/50 dark:hover:bg-teal-900 text-teal-800 dark:text-teal-200 rounded-lg">
                            1 Week
                        </button>
                        <button type="button" onclick="setFollowup(30)" class="px-3 py-2 text-xs bg-teal-100 hover:bg-teal-200 dark:bg-teal-900/50 dark:hover:bg-teal-900 text-teal-800 dark:text-teal-200 rounded-lg">
                            1 Month
                        </button>
                        <button type="button" onclick="setFollowup(90)" class="px-3 py-2 text-xs bg-teal-100 hover:bg-teal-200 dark:bg-teal-900/50 dark:hover:bg-teal-900 text-teal-800 dark:text-teal-200 rounded-lg">
                            3 Months
                        </button>
                    </div>
                </div>

                <div class="md:col-span-3">
                    <label for="followup_reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Reason for Follow-up
                    </label>
                    <input type="text" 
                           name="followup_reason" 
                           id="followup_reason"
                           placeholder="e.g., Re-check symptoms, monitor progress, review test results"
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-teal-500 dark:bg-gray-700 dark:text-white">
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex gap-3 sticky bottom-0 bg-white dark:bg-gray-900 p-4 border-t border-gray-200 dark:border-gray-700 -mx-4">
            <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors shadow-sm">
                Save Visit Record
            </button>
            <a href="{{ route('admin.patients.show', $patient) }}" class="px-8 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors">
                Cancel
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
let vaccinationIndex = 0;
let currentVaccineIndex = 0;
let currentPrescriptionIndex = 0;
const commonVaccines = @json($commonVaccines);
const administrators = @json($administrators);
const vaccineInventory = @json($vaccineInventory);

function addVaccination() {
    const container = document.getElementById('vaccinations-container');
    const noVaccinesMsg = document.getElementById('no-vaccines');
    if (noVaccinesMsg) noVaccinesMsg.remove();
    
    const index = vaccinationIndex++;
    
    const html = `
        <div class="vaccination-entry border border-gray-300 dark:border-gray-600 rounded-lg p-4 bg-gray-50 dark:bg-gray-700/30" data-index="${index}" style="display: none;">
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-medium text-gray-900 dark:text-white">Vaccine #${index + 1}</h4>
                <button type="button" 
                        onclick="removeVaccination(${index})" 
                        class="text-red-600 hover:text-red-700 dark:text-red-400 text-sm font-medium">
                    Remove
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Vaccine from Inventory -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        💉 Vaccine <span class="text-red-500">*</span>
                    </label>
                    <select name="vaccinations[${index}][inventory_item_id]" 
                            id="vaccine-inventory-${index}"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                            onchange="populateVaccineFromInventory(${index})"
                            required>
                        <option value="">Select vaccine from inventory...</option>
                        ${vaccineInventory.map(item => {
                            const qty = item.quantity_in_stock || 0;
                            const minLevel = item.minimum_stock_level || 5;
                            const stockWarning = qty <= minLevel ? ' ⚠️ LOW' : '';
                            const stockColor = qty <= 0 ? 'color: #dc2626;' : qty <= minLevel ? 'color: #ea580c;' : '';
                            return `<option value="${item.id}" 
                                data-name="${item.name || ''}" 
                                data-brand="${item.brand || ''}" 
                                data-batch="${item.batch_number || ''}" 
                                data-quantity="${qty}"
                                data-expiry="${item.expiry_date || ''}"
                                style="${stockColor}">
                                ${item.name}${item.brand ? ' (' + item.brand + ')' : ''} - ${qty} in stock${stockWarning}
                            </option>`;
                        }).join('')}
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Includes: Brand, Batch #, Expiry date (auto-tracked from inventory)</p>
                </div>

                <!-- Stock Availability Indicator -->
                <div id="vaccine-stock-indicator-${index}" class="hidden md:col-span-2 p-3 rounded-lg"></div>

                <!-- Hidden fields to store vaccine details -->
                <input type="hidden" name="vaccinations[${index}][vaccine_name]" id="vaccine-name-${index}" value="">
                <input type="hidden" name="vaccinations[${index}][vaccine_manufacturer]" id="vaccine-manufacturer-${index}" value="">
                <input type="hidden" name="vaccinations[${index}][batch_number]" id="vaccine-batch-${index}" value="">
                <input type="hidden" name="vaccinations[${index}][administered_by]" value="{{ Auth::id() }}">

                <!-- Dose Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Dose Number <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="vaccinations[${index}][dose_number]" 
                           class="dose-number-${index} w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                           min="1" 
                           value="1"
                           required>
                </div>

                <!-- Total Doses Required -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Total Doses Required <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="vaccinations[${index}][total_doses_required]" 
                           class="total-doses-${index} w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                           min="1" 
                           value="1"
                           required>
                </div>

                <!-- Administration Site -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Administration Site
                    </label>
                    <select name="vaccinations[${index}][administration_site]" 
                            class="admin-site-${index} w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Select site...</option>
                        <option value="left_arm">Left Arm</option>
                        <option value="right_arm">Right Arm</option>
                        <option value="left_thigh">Left Thigh</option>
                        <option value="right_thigh">Right Thigh</option>
                        <option value="oral">Oral</option>
                    </select>
                </div>

                <!-- Adverse Reactions -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Adverse Reactions / Side Effects
                    </label>
                    <textarea name="vaccinations[${index}][adverse_reactions]" 
                              rows="2"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                              placeholder="Any immediate reactions observed..."></textarea>
                </div>

                <!-- Notes -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Notes
                    </label>
                    <textarea name="vaccinations[${index}][notes]" 
                              rows="2"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                              placeholder="Additional notes about this vaccination..."></textarea>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
    updateVaccineCarousel();
    showVaccine(vaccinationIndex - 1);
}

function removeVaccination(index) {
    const entry = document.querySelector(`[data-index="${index}"]`);
    if (entry) {
        entry.remove();
        updateVaccineCarousel();
        const entries = document.querySelectorAll('.vaccination-entry');
        if (entries.length > 0) {
            currentVaccineIndex = Math.min(currentVaccineIndex, entries.length - 1);
            showVaccine(currentVaccineIndex);
        } else {
            document.getElementById('vaccinations-container').innerHTML = `
                <div id="no-vaccines" class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <svg class="h-12 w-12 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <p>No vaccines added yet</p>
                </div>
            `;
        }
    }
}

function showVaccine(index) {
    const entries = document.querySelectorAll('.vaccination-entry');
    entries.forEach((entry, i) => {
        entry.style.display = i === index ? 'block' : 'none';
    });
    currentVaccineIndex = index;
    updateVaccinePosition();
}

function previousVaccine() {
    const entries = document.querySelectorAll('.vaccination-entry');
    if (currentVaccineIndex > 0) {
        showVaccine(currentVaccineIndex - 1);
    }
}

function nextVaccine() {
    const entries = document.querySelectorAll('.vaccination-entry');
    if (currentVaccineIndex < entries.length - 1) {
        showVaccine(currentVaccineIndex + 1);
    }
}

function updateVaccineCarousel() {
    const entries = document.querySelectorAll('.vaccination-entry');
    const nav = document.getElementById('vaccine-nav');
    const counter = document.getElementById('vaccine-counter');
    
    if (entries.length > 0) {
        nav.classList.remove('hidden');
        counter.textContent = `${entries.length} vaccine${entries.length !== 1 ? 's' : ''}`;
        updateVaccinePosition();
    } else {
        nav.classList.add('hidden');
        counter.textContent = '';
    }
}

function updateVaccinePosition() {
    const entries = document.querySelectorAll('.vaccination-entry');
    const position = document.getElementById('vaccine-position');
    if (entries.length > 0) {
        position.textContent = `${currentVaccineIndex + 1} of ${entries.length}`;
    }
}

function updateVaccineDefaults(index) {
    const vaccineName = document.getElementById(`vaccine-name-${index}`).value;
    
    // Check if it matches a common vaccine and auto-fill defaults
    if (commonVaccines[vaccineName]) {
        document.querySelector(`.total-doses-${index}`).value = commonVaccines[vaccineName].doses;
        document.querySelector(`.admin-site-${index}`).value = commonVaccines[vaccineName].site || '';
    }
}

// Prescription Management
let prescriptionIndex = 0;
const medicineInventory = @json($medicineInventory);

function addPrescription() {
    const container = document.getElementById('prescriptions-container');
    const noPrescriptionsMsg = document.getElementById('no-prescriptions');
    if (noPrescriptionsMsg) noPrescriptionsMsg.remove();
    
    const index = prescriptionIndex++;
    
    const html = `
        <div class="prescription-entry border border-gray-300 dark:border-gray-600 rounded-lg p-4 bg-gray-50 dark:bg-gray-700/30" data-rx-index="${index}" style="display: none;">
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-medium text-gray-900 dark:text-white">Medication #${index + 1}</h4>
                <button type="button" 
                        onclick="removePrescription(${index})" 
                        class="text-red-600 hover:text-red-700 dark:text-red-400 text-sm font-medium">
                    Remove
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Medication from Inventory -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        💊 Medication <span class="text-red-500">*</span>
                    </label>
                    <select name="prescriptions[${index}][inventory_item_id]" 
                            id="med-inventory-${index}"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                            onchange="populateMedicationFromInventory(${index})"
                            required>
                        <option value="">Select medication from inventory...</option>
                        ${medicineInventory.map(item => {
                            const qty = item.quantity_in_stock || 0;
                            const minLevel = item.minimum_stock_level || 10;
                            const stockWarning = qty <= minLevel ? ' ⚠️ LOW' : '';
                            const stockColor = qty <= 0 ? 'color: #dc2626;' : qty <= minLevel ? 'color: #ea580c;' : '';
                            return `<option value="${item.id}" 
                                data-name="${item.name || ''}" 
                                data-generic="${item.generic_name || ''}" 
                                data-form="${item.dosage_form || 'tablet'}" 
                                data-strength="${item.strength || ''}" 
                                data-quantity="${qty}"
                                data-unit="${item.unit || 'tablet'}"
                                data-batch="${item.batch_number || ''}"
                                data-expiry="${item.expiry_date || ''}"
                                style="${stockColor}">
                                ${item.name} ${item.strength ? item.strength : ''} ${item.dosage_form ? '(' + item.dosage_form + ')' : ''} - ${qty} ${item.unit || 'units'}${stockWarning}
                            </option>`;
                        }).join('')}
                    </select>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Includes: Generic name, Form, Strength, Batch #, Expiry (auto-tracked from inventory)</p>
                </div>

                <!-- Stock Availability Indicator -->
                <div id="med-stock-indicator-${index}" class="hidden md:col-span-2 p-3 rounded-lg"></div>

                <!-- Hidden fields to store medication details for validation -->
                <input type="hidden" name="prescriptions[${index}][medication_name]" id="med-name-${index}" value="">
                <input type="hidden" name="prescriptions[${index}][generic_name]" id="med-generic-${index}" value="">
                <input type="hidden" name="prescriptions[${index}][form]" id="med-form-${index}" value="">
                <input type="hidden" name="prescriptions[${index}][strength]" id="med-strength-${index}" value="">

                <!-- Dosage -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Dosage <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="prescriptions[${index}][dosage]" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                           placeholder="e.g., 1 tablet, 5ml"
                           required>
                </div>

                <!-- Frequency -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Frequency <span class="text-red-500">*</span>
                    </label>
                    <select name="prescriptions[${index}][frequency]" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                            required>
                        <option value="once daily">Once daily</option>
                        <option value="twice daily">Twice daily (BID)</option>
                        <option value="three times daily">Three times daily (TID)</option>
                        <option value="four times daily">Four times daily (QID)</option>
                        <option value="every 4 hours">Every 4 hours</option>
                        <option value="every 6 hours">Every 6 hours</option>
                        <option value="every 8 hours">Every 8 hours</option>
                        <option value="as needed">As needed (PRN)</option>
                    </select>
                </div>

                <!-- Duration -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Duration (days)
                    </label>
                    <input type="number" 
                           name="prescriptions[${index}][duration_days]" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                           min="1" 
                           placeholder="e.g., 7">
                </div>

                <!-- Timing -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Timing
                    </label>
                    <select name="prescriptions[${index}][timing]" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                        <option value="">Select timing...</option>
                        <option value="before meals">Before meals</option>
                        <option value="after meals">After meals</option>
                        <option value="with meals">With meals</option>
                        <option value="on empty stomach">On empty stomach</option>
                        <option value="at bedtime">At bedtime</option>
                    </select>
                </div>

                <!-- Quantity -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Quantity to Dispense <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="prescriptions[${index}][quantity]" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                           min="1" 
                           placeholder="e.g., 20"
                           required>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Unit will be auto-set from inventory (e.g., tablets, ml, bottles)</p>
                </div>

                <!-- Hidden field for unit (comes from inventory) -->
                <input type="hidden" name="prescriptions[${index}][unit]" id="med-unit-${index}" value="">

                <!-- Instructions -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Special Instructions
                    </label>
                    <textarea name="prescriptions[${index}][instructions]" 
                              rows="2"
                              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                              placeholder="e.g., Take with plenty of water, avoid alcohol, may cause drowsiness..."></textarea>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
    updatePrescriptionCarousel();
    showPrescription(prescriptionIndex - 1);
}

function removePrescription(index) {
    const entry = document.querySelector(`[data-rx-index="${index}"]`);
    if (entry) {
        entry.remove();
        updatePrescriptionCarousel();
        const entries = document.querySelectorAll('.prescription-entry');
        if (entries.length > 0) {
            currentPrescriptionIndex = Math.min(currentPrescriptionIndex, entries.length - 1);
            showPrescription(currentPrescriptionIndex);
        } else {
            document.getElementById('prescriptions-container').innerHTML = `
                <div id="no-prescriptions" class="text-center py-8 text-gray-500 dark:text-gray-400">
                    <svg class="h-12 w-12 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <p>No medications added yet</p>
                </div>
            `;
        }
    }
}

function showPrescription(index) {
    const entries = document.querySelectorAll('.prescription-entry');
    entries.forEach((entry, i) => {
        entry.style.display = i === index ? 'block' : 'none';
    });
    currentPrescriptionIndex = index;
    updatePrescriptionPosition();
}

function previousPrescription() {
    const entries = document.querySelectorAll('.prescription-entry');
    if (currentPrescriptionIndex > 0) {
        showPrescription(currentPrescriptionIndex - 1);
    }
}

function nextPrescription() {
    const entries = document.querySelectorAll('.prescription-entry');
    if (currentPrescriptionIndex < entries.length - 1) {
        showPrescription(currentPrescriptionIndex + 1);
    }
}

function updatePrescriptionCarousel() {
    const entries = document.querySelectorAll('.prescription-entry');
    const nav = document.getElementById('prescription-nav');
    const counter = document.getElementById('prescription-counter');
    
    if (entries.length > 0) {
        nav.classList.remove('hidden');
        counter.textContent = `${entries.length} medication${entries.length !== 1 ? 's' : ''}`;
        updatePrescriptionPosition();
    } else {
        nav.classList.add('hidden');
        counter.textContent = '';
    }
}

function updatePrescriptionPosition() {
    const entries = document.querySelectorAll('.prescription-entry');
    const position = document.getElementById('prescription-position');
    if (entries.length > 0) {
        position.textContent = `${currentPrescriptionIndex + 1} of ${entries.length}`;
    }
}

// Follow-up Appointment Management
function toggleFollowup() {
    const checkbox = document.getElementById('schedule_followup');
    const fields = document.getElementById('followup-fields');
    
    if (checkbox.checked) {
        fields.classList.remove('hidden');
        // Set default to 1 week from today
        setFollowup(7);
    } else {
        fields.classList.add('hidden');
    }
}

function setFollowup(days) {
    const visitDate = document.querySelector('input[name="visit_date"]').value || '{{ date("Y-m-d") }}';
    const followupDate = new Date(visitDate);
    followupDate.setDate(followupDate.getDate() + days);
    
    const year = followupDate.getFullYear();
    const month = String(followupDate.getMonth() + 1).padStart(2, '0');
    const day = String(followupDate.getDate()).padStart(2, '0');
    
    document.getElementById('followup_date').value = `${year}-${month}-${day}`;
}

// Inventory Auto-Population Functions
function populateVaccineFromInventory(index) {
    const select = document.getElementById(`vaccine-inventory-${index}`);
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        // Populate hidden fields with inventory data
        const vaccineName = option.dataset.name || '';
        document.getElementById(`vaccine-name-${index}`).value = vaccineName;
        document.getElementById(`vaccine-manufacturer-${index}`).value = option.dataset.brand || '';
        document.getElementById(`vaccine-batch-${index}`).value = option.dataset.batch || '';
        
        // Auto-fill dose defaults based on vaccine type
        if (commonVaccines[vaccineName]) {
            document.querySelector(`.total-doses-${index}`).value = commonVaccines[vaccineName].doses;
            document.querySelector(`.admin-site-${index}`).value = commonVaccines[vaccineName].site || '';
        }
        
        // Show stock indicator with details
        const stockQty = parseInt(option.dataset.quantity) || 0;
        const indicator = document.getElementById(`vaccine-stock-indicator-${index}`);
        const brand = option.dataset.brand || 'Unknown brand';
        const batch = option.dataset.batch || 'No batch';
        const expiry = option.dataset.expiry || 'No expiry date';
        
        if (stockQty <= 0) {
            indicator.className = 'md:col-span-2 p-3 rounded-lg bg-red-100 dark:bg-red-900/20 border border-red-300 dark:border-red-700';
            indicator.innerHTML = `<div class="flex items-center text-red-700 dark:text-red-400">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span><strong>OUT OF STOCK</strong> • Brand: ${brand} • Batch: ${batch}</span>
            </div>`;
        } else if (stockQty <= 5) {
            indicator.className = 'md:col-span-2 p-3 rounded-lg bg-orange-100 dark:bg-orange-900/20 border border-orange-300 dark:border-orange-700';
            indicator.innerHTML = `<div class="flex items-center text-orange-700 dark:text-orange-400">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span><strong>LOW STOCK: ${stockQty} left</strong> • Brand: ${brand} • Batch: ${batch} • Expires: ${expiry}</span>
            </div>`;
        } else {
            indicator.className = 'md:col-span-2 p-3 rounded-lg bg-green-100 dark:bg-green-900/20 border border-green-300 dark:border-green-700';
            indicator.innerHTML = `<div class="flex items-center text-green-700 dark:text-green-400">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>${stockQty} doses available</strong> • Brand: ${brand} • Batch: ${batch} • Expires: ${expiry}</span>
            </div>`;
        }
        indicator.classList.remove('hidden');
    } else {
        // Clear when deselected
        document.getElementById(`vaccine-name-${index}`).value = '';
        document.getElementById(`vaccine-manufacturer-${index}`).value = '';
        document.getElementById(`vaccine-batch-${index}`).value = '';
        document.getElementById(`vaccine-stock-indicator-${index}`).classList.add('hidden');
    }
}

function populateMedicationFromInventory(index) {
    const select = document.getElementById(`med-inventory-${index}`);
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        // Populate hidden fields with inventory data
        document.getElementById(`med-name-${index}`).value = option.dataset.name || '';
        document.getElementById(`med-generic-${index}`).value = option.dataset.generic || '';
        document.getElementById(`med-form-${index}`).value = option.dataset.form || 'tablet';
        document.getElementById(`med-strength-${index}`).value = option.dataset.strength || '';
        document.getElementById(`med-unit-${index}`).value = option.dataset.unit || 'tablet';
        
        // Show stock indicator with details
        const stockQty = parseInt(option.dataset.quantity) || 0;
        const unit = option.dataset.unit || 'units';
        const indicator = document.getElementById(`med-stock-indicator-${index}`);
        const generic = option.dataset.generic || 'N/A';
        const batch = option.dataset.batch || 'No batch';
        const expiry = option.dataset.expiry || 'No expiry date';
        
        if (stockQty <= 0) {
            indicator.className = 'md:col-span-2 p-3 rounded-lg bg-red-100 dark:bg-red-900/20 border border-red-300 dark:border-red-700';
            indicator.innerHTML = `<div class="flex items-center text-red-700 dark:text-red-400">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span><strong>OUT OF STOCK</strong> • Generic: ${generic} • Batch: ${batch} • Unit: ${unit}</span>
            </div>`;
        } else if (stockQty <= 10) {
            indicator.className = 'md:col-span-2 p-3 rounded-lg bg-orange-100 dark:bg-orange-900/20 border border-orange-300 dark:border-orange-700';
            indicator.innerHTML = `<div class="flex items-center text-orange-700 dark:text-orange-400">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span><strong>LOW STOCK: ${stockQty} ${unit} left</strong> • Generic: ${generic} • Batch: ${batch} • Expires: ${expiry}</span>
            </div>`;
        } else {
            indicator.className = 'md:col-span-2 p-3 rounded-lg bg-green-100 dark:bg-green-900/20 border border-green-300 dark:border-green-700';
            indicator.innerHTML = `<div class="flex items-center text-green-700 dark:text-green-400">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span><strong>${stockQty} ${unit} available</strong> • Generic: ${generic} • Batch: ${batch} • Expires: ${expiry}</span>
            </div>`;
        }
        indicator.classList.remove('hidden');
    } else {
        // Clear when deselected
        document.getElementById(`med-name-${index}`).value = '';
        document.getElementById(`med-generic-${index}`).value = '';
        document.getElementById(`med-form-${index}`).value = '';
        document.getElementById(`med-strength-${index}`).value = '';
        document.getElementById(`med-unit-${index}`).value = '';
        document.getElementById(`med-stock-indicator-${index}`).classList.add('hidden');
    }
}

// Context-Aware Validation
function validateVisitForm() {
    const warnings = [];
    const visitType = document.getElementById('visit_type').value;
    const reason = document.getElementById('reason').value.toLowerCase();
    const temperature = document.querySelector('input[name="temperature"]').value;
    const weight = document.querySelector('input[name="weight"]').value;
    const height = document.querySelector('input[name="height"]').value;
    const patientAge = {{ $patient->date_of_birth->age }};
    const vaccinationsCount = document.querySelectorAll('.vaccination-entry').length;
    const prescriptionsCount = document.querySelectorAll('.prescription-entry').length;
    const diagnosis = document.querySelector('textarea[name="diagnosis"]').value;
    
    // Sick visit validations
    if (visitType === 'sick_visit') {
        if (!temperature) {
            warnings.push('Temperature not recorded for sick visit');
        }
        if (reason.includes('fever') && !temperature) {
            warnings.push('Fever mentioned in complaint but temperature not recorded');
        }
        if (!diagnosis) {
            warnings.push('Diagnosis/Assessment empty for sick visit');
        }
    }
    
    // Checkup validations
    if (visitType === 'checkup') {
        if (patientAge < 2 && (!weight || !height)) {
            warnings.push('Weight and height recommended for infant/toddler checkup (patient is ' + patientAge + ' years old)');
        }
        if (patientAge < 5 && !weight) {
            warnings.push('Weight measurement recommended for young child checkup');
        }
    }
    
    // Vaccination visit validations
    if (visitType === 'vaccination') {
        if (vaccinationsCount === 0) {
            warnings.push('No vaccines recorded for vaccination visit');
        }
    }
    
    // General warnings
    if (reason.includes('cough') || reason.includes('respiratory') || reason.includes('breathing')) {
        const respiratoryRate = document.querySelector('input[name="respiratory_rate"]').value;
        const oxygenSat = document.querySelector('input[name="oxygen_saturation"]').value;
        if (!respiratoryRate && !oxygenSat) {
            warnings.push('Respiratory complaint but no respiratory rate or oxygen saturation recorded');
        }
    }
    
    if (prescriptionsCount > 0 && !diagnosis) {
        warnings.push('Medications prescribed but no diagnosis documented');
    }
    
    // Display warnings or hide alert
    const alertBox = document.getElementById('validation-alerts');
    const warningList = document.getElementById('validation-list');
    
    if (warnings.length > 0) {
        warningList.innerHTML = warnings.map(w => `<li>${w}</li>`).join('');
        alertBox.classList.remove('hidden');
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Allow user to proceed anyway after seeing warnings
        return confirm('There are ' + warnings.length + ' data quality warnings. Do you want to save anyway?');
    } else {
        alertBox.classList.add('hidden');
        return true;
    }
}

// Real-time validation trigger (show warnings without blocking)
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for real-time validation (non-blocking)
    const visitTypeSelect = document.getElementById('visit_type');
    if (visitTypeSelect) {
        visitTypeSelect.addEventListener('change', function() {
            // Small delay to ensure DOM is updated
            setTimeout(showRealtimeWarnings, 100);
        });
    }
    
    // Add blur events to key fields
    const keyFields = ['reason', 'temperature', 'weight', 'height', 'diagnosis'];
    keyFields.forEach(fieldName => {
        const field = document.querySelector(`[name="${fieldName}"]`);
        if (field) {
            field.addEventListener('blur', function() {
                showRealtimeWarnings();
            });
            // Also trigger on input for immediate feedback
            field.addEventListener('input', function() {
                showRealtimeWarnings();
            });
        }
    });
});

function showRealtimeWarnings() {
    const warnings = [];
    const visitType = document.getElementById('visit_type').value;
    
    if (!visitType) return; // Don't show warnings until visit type is selected
    
    const reason = document.getElementById('reason').value.toLowerCase();
    const temperature = document.querySelector('input[name="temperature"]').value;
    const diagnosis = document.querySelector('textarea[name="diagnosis"]').value;
    const patientAge = {{ $patient->date_of_birth->age }};
    
    // Contextual warnings based on visit type
    if (visitType === 'sick_visit' && !temperature) {
        warnings.push('Consider recording temperature for sick visit');
    }
    
    if (visitType === 'sick_visit' && !diagnosis) {
        warnings.push('Diagnosis/Assessment recommended for sick visit');
    }
    
    if (visitType === 'checkup' && patientAge < 2) {
        const weight = document.querySelector('input[name="weight"]').value;
        const height = document.querySelector('input[name="height"]').value;
        if (!weight || !height) {
            warnings.push('Weight and height measurements recommended for young children');
        }
    }
    
    // Show/hide alert
    const alertBox = document.getElementById('validation-alerts');
    const warningList = document.getElementById('validation-list');
    
    if (warnings.length > 0) {
        warningList.innerHTML = warnings.map(w => `<li>${w}</li>`).join('');
        alertBox.classList.remove('hidden');
    } else {
        alertBox.classList.add('hidden');
    }
}

// Chief Complaint - filter options based on search input
function filterComplaints() {
    const searchInput = document.getElementById('complaint_search').value.toLowerCase();
    const select = document.getElementById('chief_complaint_ids');
    const options = select.querySelectorAll('.complaint-option');
    
    let visibleCount = 0;
    options.forEach(option => {
        const searchText = option.dataset.search || '';
        if (searchText.includes(searchInput) || searchInput === '') {
            option.style.display = '';
            visibleCount++;
        } else {
            option.style.display = 'none';
        }
    });
}

// Chief Complaint - populate textarea when dropdown selected
function populateComplaintText() {
    const select = document.getElementById('chief_complaint_ids');
    const textarea = document.getElementById('reason');
    const selectedOptions = Array.from(select.selectedOptions);
    
    if (selectedOptions.length > 0) {
        const complaints = selectedOptions.map(opt => opt.dataset.complaint).filter(Boolean);
        textarea.value = complaints.join('; ');
    }
}

// Diagnosis Code - filter options based on search input
function filterDiagnosisCodes() {
    const searchInput = document.getElementById('diagnosis_search').value.toLowerCase();
    const select = document.getElementById('diagnosis_code_ids');
    const options = select.querySelectorAll('.diagnosis-option');
    
    let visibleCount = 0;
    options.forEach(option => {
        const searchText = option.dataset.search || '';
        if (searchText.includes(searchInput) || searchInput === '') {
            option.style.display = '';
            visibleCount++;
        } else {
            option.style.display = 'none';
        }
    });
}

// Diagnosis Code - populate textarea when code selected
function populateDiagnosisText() {
    const select = document.getElementById('diagnosis_code_ids');
    const textarea = document.getElementById('diagnosis');
    const selectedOptions = Array.from(select.selectedOptions);
    
    if (selectedOptions.length > 0) {
        const diagnoses = selectedOptions.map(opt => {
            const code = opt.dataset.code;
            const description = opt.dataset.description;
            return `${code} - ${description}`;
        }).filter(Boolean);
        textarea.value = diagnoses.join('\n');
    }
}


</script>
@endpush

@endsection
