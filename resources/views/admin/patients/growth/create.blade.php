@extends('layouts.admin')

@section('title', 'Add Growth Record - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.patients.show', $patient) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Patient
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Add Growth Record</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">{{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->date_of_birth->age }} years old</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form action="{{ route('admin.patients.growth.store', $patient) }}" method="POST">
            @csrf

            <!-- Measurement Date -->
            <div class="mb-6">
                <label for="measurement_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Measurement Date <span class="text-red-500">*</span>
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

            <!-- Growth Measurements -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Growth Measurements</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Weight -->
                    <div>
                        <label for="weight" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Weight (kg)
                        </label>
                        <input type="number" 
                               name="weight" 
                               id="weight"
                               step="0.01"
                               min="0"
                               max="500"
                               value="{{ old('weight') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('weight') border-red-500 @enderror">
                        @error('weight')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Height -->
                    <div>
                        <label for="height" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Height (cm)
                        </label>
                        <input type="number" 
                               name="height" 
                               id="height"
                               step="0.01"
                               min="0"
                               max="300"
                               value="{{ old('height') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('height') border-red-500 @enderror">
                        @error('height')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Head Circumference -->
                    <div>
                        <label for="head_circumference" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Head Circumference (cm) <span class="text-xs text-gray-500">For infants</span>
                        </label>
                        <input type="number" 
                               name="head_circumference" 
                               id="head_circumference"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old('head_circumference') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('head_circumference') border-red-500 @enderror">
                        @error('head_circumference')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- BMI (auto-calculated) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            BMI <span class="text-xs text-gray-500">Auto-calculated</span>
                        </label>
                        <div class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700 text-gray-500">
                            Will be calculated automatically
                        </div>
                    </div>
                </div>
            </div>

            <!-- WHO Percentiles -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">WHO Growth Percentiles (Optional)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="weight_for_age_percentile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Weight-for-Age %
                        </label>
                        <input type="number" 
                               name="weight_for_age_percentile" 
                               id="weight_for_age_percentile"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old('weight_for_age_percentile') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    </div>

                    <div>
                        <label for="height_for_age_percentile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Height-for-Age %
                        </label>
                        <input type="number" 
                               name="height_for_age_percentile" 
                               id="height_for_age_percentile"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old('height_for_age_percentile') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    </div>

                    <div>
                        <label for="bmi_for_age_percentile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            BMI-for-Age %
                        </label>
                        <input type="number" 
                               name="bmi_for_age_percentile" 
                               id="bmi_for_age_percentile"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old('bmi_for_age_percentile') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    </div>

                    <div>
                        <label for="head_circumference_percentile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Head Circumference %
                        </label>
                        <input type="number" 
                               name="head_circumference_percentile" 
                               id="head_circumference_percentile"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old('head_circumference_percentile') }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
            </div>

            <!-- Development & Notes -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Development & Notes</h3>
                <div class="space-y-4">
                    <div>
                        <label for="developmental_milestones" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Developmental Milestones
                        </label>
                        <textarea name="developmental_milestones" 
                                  id="developmental_milestones"
                                  rows="2"
                                  placeholder="e.g., Can walk, talks in sentences, sits independently"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('developmental_milestones') }}</textarea>
                    </div>

                    <div>
                        <label for="nutrition_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nutrition Notes
                        </label>
                        <textarea name="nutrition_notes" 
                                  id="nutrition_notes"
                                  rows="2"
                                  placeholder="Appetite, dietary habits, feeding issues"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('nutrition_notes') }}</textarea>
                    </div>

                    <div>
                        <label for="behavior_sleep_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Behavior / Sleep Notes
                        </label>
                        <textarea name="behavior_sleep_notes" 
                                  id="behavior_sleep_notes"
                                  rows="2"
                                  placeholder="Sleep patterns, behavior observations"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('behavior_sleep_notes') }}</textarea>
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            General Notes
                        </label>
                        <textarea name="notes" 
                                  id="notes"
                                  rows="3"
                                  placeholder="Any additional observations"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex gap-3">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    Save Growth Record
                </button>
                <a href="{{ route('admin.patients.show', $patient) }}" class="px-6 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
