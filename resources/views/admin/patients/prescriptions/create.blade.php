@extends('layouts.admin')

@section('title', 'New Prescription - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <a href="{{ route('admin.patients.prescriptions.index', $patient) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400">
        <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Prescriptions
    </a>

    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">💊 New Prescription</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            For: {{ $patient->first_name }} {{ $patient->last_name }}
            • {{ $patient->age }} • {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('M d, Y') }}
        </p>
    </div>

    <!-- Template Selector -->
    <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/20">
        <label for="template_selector" class="mb-2 block text-sm font-medium text-blue-900 dark:text-blue-300">
            📋 Quick Start: Select from Common Pediatric Medications
        </label>
        <select id="template_selector" 
                class="w-full rounded-lg border-blue-300 dark:border-blue-600 dark:bg-gray-700 dark:text-white"
                onchange="loadTemplate(this.value)">
            <option value="">Choose a template to auto-fill...</option>
            @foreach($templates->groupBy('category') as $category => $categoryTemplates)
                <optgroup label="{{ ucfirst($category) }}">
                    @foreach($categoryTemplates as $template)
                        <option value="{{ $template->id }}"
                                data-medication="{{ $template->medication_name }}"
                                data-dosage="{{ $template->dosage_instruction }}"
                                data-frequency="{{ $template->frequency }}"
                                data-duration="{{ $template->duration_days }}"
                                data-instructions="{{ $template->instructions }}"
                                data-warnings="{{ $template->common_warnings }}">
                            {{ $template->name }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-blue-700 dark:text-blue-400">
            Templates include age-appropriate dosing, frequency, and safety warnings
        </p>
    </div>

    <form action="{{ route('admin.patients.prescriptions.store', $patient) }}" method="POST" class="space-y-6">
        @csrf

        <!-- Medication Details -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Medication Details</h2>
            
            <div class="space-y-4">
                <div>
                    <label for="medication_name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Medication Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="medication_name" id="medication_name" 
                           value="{{ old('medication_name') }}" required
                           placeholder="e.g., Paracetamol, Amoxicillin"
                           class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    @error('medication_name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="dosage" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Dosage <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="dosage" id="dosage" 
                               value="{{ old('dosage') }}" required
                               placeholder="e.g., 250mg, 5ml, 10-15mg/kg"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('dosage')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="frequency" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Frequency <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="frequency" id="frequency" 
                               value="{{ old('frequency') }}" required
                               placeholder="e.g., Every 6 hours, 3 times daily"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('frequency')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label for="duration" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Duration
                        </label>
                        <input type="text" name="duration" id="duration" 
                               value="{{ old('duration') }}"
                               placeholder="e.g., 7 days, 2 weeks, As needed"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('duration')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Quantity
                        </label>
                        <input type="number" name="quantity" id="quantity" 
                               value="{{ old('quantity') }}" min="1"
                               placeholder="e.g., 1 bottle, 20 tablets"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('quantity')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="instructions" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Instructions
                    </label>
                    <textarea name="instructions" id="instructions" rows="3"
                              placeholder="e.g., Take with food. Shake well before use. Complete full course."
                              class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('instructions') }}</textarea>
                    @error('instructions')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Prescription Info -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Prescription Information</h2>
            
            <div class="space-y-4">
                <div>
                    <label for="prescribed_date" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Prescribed Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="prescribed_date" id="prescribed_date" 
                           value="{{ old('prescribed_date', date('Y-m-d')) }}" required
                           max="{{ date('Y-m-d') }}"
                           class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    @error('prescribed_date')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Internal Notes
                    </label>
                    <textarea name="notes" id="notes" rows="2"
                              placeholder="Additional notes for internal use only"
                              class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white transition-colors hover:bg-blue-700">
                ✓ Save Prescription
            </button>
            <a href="{{ route('admin.patients.prescriptions.index', $patient) }}" 
               class="rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 transition-colors hover:bg-gray-300 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                Cancel
            </a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function loadTemplate(templateId) {
        if (!templateId) {
            // Clear fields if no template selected
            document.getElementById('medication_name').value = '';
            document.getElementById('dosage').value = '';
            document.getElementById('frequency').value = '';
            document.getElementById('duration').value = '';
            document.getElementById('instructions').value = '';
            return;
        }
        
        const select = document.getElementById('template_selector');
        const option = select.options[select.selectedIndex];
        
        if (!option.dataset.medication) return;
        
        // Auto-fill all fields from data attributes
        document.getElementById('medication_name').value = option.dataset.medication || '';
        document.getElementById('dosage').value = option.dataset.dosage || '';
        document.getElementById('frequency').value = option.dataset.frequency || '';
        document.getElementById('duration').value = option.dataset.duration ? option.dataset.duration + ' days' : '';
        
        let instructions = option.dataset.instructions || '';
        const warnings = option.dataset.warnings || '';
        if (warnings) {
            instructions += (instructions ? '\n\n' : '') + 'Warnings: ' + warnings;
        }
        document.getElementById('instructions').value = instructions;
        
        // Visual feedback
        const fields = ['medication_name', 'dosage', 'frequency', 'duration', 'instructions'];
        fields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field && field.value) {
                field.style.backgroundColor = '#d1fae5';
                setTimeout(() => field.style.backgroundColor = '', 1000);
            }
        });
    }
</script>
@endpush
@endsection
