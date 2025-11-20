@extends('layouts.admin')

@section('title', 'Edit Vaccination - ' . $patient->first_name . ' ' . $patient->last_name)

@section('content')
<div class="mx-auto max-w-3xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
    <!-- Back Button -->
    <a href="{{ route('admin.patients.vaccinations.index', $patient) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400">
        <svg class="mr-1 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
        Back to Vaccinations
    </a>

    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">💉 Edit Vaccination Record</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            For: {{ $patient->first_name }} {{ $patient->last_name }}
            • {{ $patient->age }} • {{ \Carbon\Carbon::parse($patient->date_of_birth)->format('M d, Y') }}
        </p>
    </div>

    <form action="{{ route('admin.patients.vaccinations.update', [$patient, $vaccination]) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Vaccine Information -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Vaccine Information</h2>
            
            <div class="space-y-4">
                <!-- Vaccine Name -->
                <div>
                    <label for="vaccine_name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Vaccine Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="vaccine_name" id="vaccine_name" 
                           value="{{ old('vaccine_name', $vaccination->vaccine_name) }}" required
                           class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    @error('vaccine_name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <!-- Manufacturer -->
                    <div>
                        <label for="vaccine_manufacturer" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Manufacturer
                        </label>
                        <input type="text" name="vaccine_manufacturer" id="vaccine_manufacturer" 
                               value="{{ old('vaccine_manufacturer', $vaccination->vaccine_manufacturer) }}"
                               placeholder="e.g., Pfizer, Sanofi, GSK"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('vaccine_manufacturer')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Batch Number -->
                    <div>
                        <label for="batch_number" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Batch/Lot Number
                        </label>
                        <input type="text" name="batch_number" id="batch_number" 
                               value="{{ old('batch_number', $vaccination->batch_number) }}"
                               placeholder="e.g., AB-12345"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('batch_number')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <!-- Dose Number -->
                    <div>
                        <label for="dose_number" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Dose Number <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="dose_number" id="dose_number" 
                               value="{{ old('dose_number', $vaccination->dose_number) }}" min="1" required
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('dose_number')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Total Doses Required -->
                    <div>
                        <label for="total_doses_required" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Total Doses Required <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="total_doses_required" id="total_doses_required" 
                               value="{{ old('total_doses_required', $vaccination->total_doses_required) }}" min="1" required
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('total_doses_required')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Administration Details -->
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Administration Details</h2>
            
            <div class="space-y-4">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <!-- Administered Date -->
                    <div>
                        <label for="administered_date" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Date Administered <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="administered_date" id="administered_date" 
                               value="{{ old('administered_date', $vaccination->administered_date->format('Y-m-d')) }}" required
                               max="{{ date('Y-m-d') }}"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('administered_date')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Next Due Date -->
                    <div>
                        <label for="next_due_date" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Next Dose Due Date
                        </label>
                        <input type="date" name="next_due_date" id="next_due_date" 
                               value="{{ old('next_due_date', $vaccination->next_due_date?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        @error('next_due_date')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <!-- Administration Site -->
                    <div>
                        <label for="administration_site" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Administration Site
                        </label>
                        <select name="administration_site" id="administration_site"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Select site...</option>
                            <option value="left_arm" {{ old('administration_site', $vaccination->administration_site) == 'left_arm' ? 'selected' : '' }}>Left Arm</option>
                            <option value="right_arm" {{ old('administration_site', $vaccination->administration_site) == 'right_arm' ? 'selected' : '' }}>Right Arm</option>
                            <option value="left_thigh" {{ old('administration_site', $vaccination->administration_site) == 'left_thigh' ? 'selected' : '' }}>Left Thigh</option>
                            <option value="right_thigh" {{ old('administration_site', $vaccination->administration_site) == 'right_thigh' ? 'selected' : '' }}>Right Thigh</option>
                            <option value="oral" {{ old('administration_site', $vaccination->administration_site) == 'oral' ? 'selected' : '' }}>Oral</option>
                            <option value="nasal" {{ old('administration_site', $vaccination->administration_site) == 'nasal' ? 'selected' : '' }}>Nasal</option>
                        </select>
                        @error('administration_site')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Administered By -->
                    <div>
                        <label for="administered_by" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Administered By <span class="text-red-500">*</span>
                        </label>
                        <select name="administered_by" id="administered_by" required
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Select administrator...</option>
                            @foreach($administrators as $admin)
                                <option value="{{ $admin->id }}" 
                                    {{ old('administered_by', $vaccination->administered_by) == $admin->id ? 'selected' : '' }}>
                                    {{ $admin->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('administered_by')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Adverse Reactions -->
                <div>
                    <label for="adverse_reactions" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Adverse Reactions
                    </label>
                    <textarea name="adverse_reactions" id="adverse_reactions" rows="2"
                              placeholder="Note any adverse reactions (redness, swelling, fever, etc.)"
                              class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('adverse_reactions', $vaccination->adverse_reactions) }}</textarea>
                    @error('adverse_reactions')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Additional Notes
                    </label>
                    <textarea name="notes" id="notes" rows="2"
                              placeholder="Any additional information about this vaccination"
                              class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">{{ old('notes', $vaccination->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white transition-colors hover:bg-blue-700">
                ✓ Update Vaccination Record
            </button>
            <a href="{{ route('admin.patients.vaccinations.index', $patient) }}" 
               class="rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-900 transition-colors hover:bg-gray-300 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
