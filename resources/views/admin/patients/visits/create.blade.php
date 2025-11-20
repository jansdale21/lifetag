@extends('layouts.admin')

@section('title', 'New Visit - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.patients.show', $patient) }}" class="mb-4 flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400">
            <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Patient
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">New Visit Record</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">
            Patient: {{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->date_of_birth->age }} years old
        </p>
    </div>

    <form action="{{ route('admin.patients.visits.store', $patient) }}" method="POST">
        @csrf

        <div class="space-y-6">
            <!-- Basic Visit Information -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Visit Information</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Visit Date <span class="text-red-500">*</span></label>
                        <input type="date" name="visit_date" value="{{ old('visit_date', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required
                               class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Visit Type <span class="text-red-500">*</span></label>
                        <select name="visit_type" required
                                class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="checkup">Check-up</option>
                            <option value="sick-visit">Sick Visit</option>
                            <option value="immunization">Immunization</option>
                            <option value="follow-up">Follow-up</option>
                            <option value="emergency">Emergency</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SOAP Notes -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Clinical Notes</h2>

                <div class="space-y-4">
                    <!-- Chief Complaint / Subjective -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">
                            Chief Complaint <span class="text-red-500">*</span>
                        </label>
                        <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">
                            What is the patient here for? Main symptoms or reason for visit
                        </p>
                        <textarea name="subjective" rows="3" required
                                  placeholder="e.g., Fever for 2 days, cough with runny nose"
                                  class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('subjective') }}</textarea>
                    </div>

                    <!-- Physical Findings / Objective -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">
                            Examination Findings
                        </label>
                        <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">
                            Vital signs and physical exam findings
                        </p>
                        <textarea name="objective" rows="3"
                                  placeholder="e.g., Temp: 38.2°C, HR: 110 bpm, Throat: red and swollen"
                                  class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('objective') }}</textarea>
                    </div>

                    <!-- Diagnosis / Assessment -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">
                            Diagnosis
                        </label>
                        <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">
                            What is the diagnosis?
                        </p>
                        <textarea name="assessment" rows="2"
                                  placeholder="e.g., Viral upper respiratory infection"
                                  class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('assessment') }}</textarea>
                    </div>

                    <!-- Treatment Plan -->
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-900 dark:text-white">
                            Treatment Plan
                        </label>
                        <p class="mb-2 text-xs text-gray-500 dark:text-gray-400">
                            Medications, advice, follow-up instructions
                        </p>
                        <textarea name="plan" rows="3"
                                  placeholder="e.g., Paracetamol for fever, increase fluids, return if not improving in 3 days"
                                  class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('plan') }}</textarea>
                    </div>

                    <!-- Optional Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Additional Notes (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="Any other relevant information"
                                  class="mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex gap-3">
                <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white transition-colors hover:bg-blue-700">
                    Save Visit Record
                </button>
                <a href="{{ route('admin.patients.show', $patient) }}" class="rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 transition-colors hover:bg-gray-300 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
