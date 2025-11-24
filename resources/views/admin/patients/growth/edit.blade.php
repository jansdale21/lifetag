@extends('layouts.admin')

@section('title', 'Edit Growth Record - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.patients.growth.index', $patient) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Growth Records
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Growth Record</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">{{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->date_of_birth->age }} years old</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form action="{{ route('admin.patients.growth.update', [$patient, $growthRecord]) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Measurement Date -->
            <div class="mb-6">
                <label for="measurement_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Measurement Date <span class="text-red-500">*</span>
                </label>
                <input type="date" 
                       name="measurement_date" 
                       id="measurement_date"
                       value="{{ old('measurement_date', $growthRecord->measurement_date->format('Y-m-d')) }}"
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
                               value="{{ old('weight', $growthRecord->weight_kg) }}"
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
                               value="{{ old('height', $growthRecord->height_cm) }}"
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
                               value="{{ old('head_circumference', $growthRecord->head_circumference_cm) }}"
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
                            @if($growthRecord->bmi)
                                Current: {{ number_format($growthRecord->bmi, 1) }}
                            @else
                                Will be calculated automatically
                            @endif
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
                               value="{{ old('weight_for_age_percentile', $growthRecord->weight_for_age_percentile) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('weight_for_age_percentile') border-red-500 @enderror">
                        @error('weight_for_age_percentile')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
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
                               value="{{ old('height_for_age_percentile', $growthRecord->height_for_age_percentile) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('height_for_age_percentile') border-red-500 @enderror">
                        @error('height_for_age_percentile')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="weight_for_height_percentile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Weight-for-Height %
                        </label>
                        <input type="number" 
                               name="weight_for_height_percentile" 
                               id="weight_for_height_percentile"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old('weight_for_height_percentile', $growthRecord->weight_for_height_percentile) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('weight_for_height_percentile') border-red-500 @enderror">
                        @error('weight_for_height_percentile')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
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
                               value="{{ old('bmi_for_age_percentile', $growthRecord->bmi_for_age_percentile) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('bmi_for_age_percentile') border-red-500 @enderror">
                        @error('bmi_for_age_percentile')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="head_circumference_for_age_percentile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Head Circumference-for-Age %
                        </label>
                        <input type="number" 
                               name="head_circumference_for_age_percentile" 
                               id="head_circumference_for_age_percentile"
                               step="0.01"
                               min="0"
                               max="100"
                               value="{{ old('head_circumference_for_age_percentile', $growthRecord->head_circumference_for_age_percentile) }}"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('head_circumference_for_age_percentile') border-red-500 @enderror">
                        @error('head_circumference_for_age_percentile')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Notes (Optional)
                </label>
                <textarea name="notes" 
                          id="notes"
                          rows="4"
                          class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white @error('notes') border-red-500 @enderror"
                          placeholder="Any additional observations or notes...">{{ old('notes', $growthRecord->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('admin.patients.growth.index', $patient) }}" 
                   class="px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                    Update Record
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
