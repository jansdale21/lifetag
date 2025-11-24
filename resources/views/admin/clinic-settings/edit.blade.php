@extends('layouts.admin')

@section('title', 'Clinic Settings')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Clinic Settings</h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage clinic and doctor information for prescriptions</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900 dark:border-green-700 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- Clinic Settings Form -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Clinic Information</h2>
        
        <form method="POST" action="{{ route('admin.clinic-settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="mb-6">
                <label for="clinic_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Clinic Name <span class="text-red-500">*</span>
                </label>
                <input type="text" id="clinic_name" name="clinic_name" value="{{ old('clinic_name', $settings->clinic_name) }}" required
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('clinic_name') border-red-500 @enderror">
                @error('clinic_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="clinic_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Clinic Address
                </label>
                <textarea id="clinic_address" name="clinic_address" rows="2"
                          class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('clinic_address') border-red-500 @enderror">{{ old('clinic_address', $settings->clinic_address) }}</textarea>
                @error('clinic_address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="clinic_phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Clinic Phone
                    </label>
                    <input type="text" id="clinic_phone" name="clinic_phone" value="{{ old('clinic_phone', $settings->clinic_phone) }}"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('clinic_phone') border-red-500 @enderror">
                    @error('clinic_phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="clinic_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Clinic Email
                    </label>
                    <input type="email" id="clinic_email" name="clinic_email" value="{{ old('clinic_email', $settings->clinic_email) }}"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('clinic_email') border-red-500 @enderror">
                    @error('clinic_email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <hr class="my-8 border-gray-300 dark:border-gray-600">

            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Doctor Information</h2>

            <div class="mb-6">
                <label for="doctor_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Doctor Name
                </label>
                <input type="text" id="doctor_name" name="doctor_name" value="{{ old('doctor_name', $settings->doctor_name) }}"
                       class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('doctor_name') border-red-500 @enderror">
                @error('doctor_name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label for="doctor_license_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        License Number
                    </label>
                    <input type="text" id="doctor_license_number" name="doctor_license_number" value="{{ old('doctor_license_number', $settings->doctor_license_number) }}"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('doctor_license_number') border-red-500 @enderror">
                    @error('doctor_license_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="doctor_ptr_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        PTR Number
                    </label>
                    <input type="text" id="doctor_ptr_number" name="doctor_ptr_number" value="{{ old('doctor_ptr_number', $settings->doctor_ptr_number) }}"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('doctor_ptr_number') border-red-500 @enderror">
                    @error('doctor_ptr_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="doctor_s2_license" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        S2 License
                    </label>
                    <input type="text" id="doctor_s2_license" name="doctor_s2_license" value="{{ old('doctor_s2_license', $settings->doctor_s2_license) }}"
                           class="w-full border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 dark:bg-gray-700 dark:text-white @error('doctor_s2_license') border-red-500 @enderror">
                    @error('doctor_s2_license')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <hr class="my-8 border-gray-300 dark:border-gray-600">

            <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Doctor E-Signature</h2>

            <div class="mb-6">
                <label for="doctor_signature" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Upload Signature Image
                </label>
                <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">
                    Upload a PNG or JPG image of the doctor's signature (max 2MB). This will appear on all prescriptions.
                </p>
                
                <div id="signature-preview" class="mb-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg" style="{{ $settings->doctor_signature_path ? '' : 'display: none;' }}">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Current Signature:</p>
                        <button type="button" id="remove-signature" class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium">
                            Remove
                        </button>
                    </div>
                    <img id="signature-image" src="{{ $settings->doctor_signature_path ? asset($settings->doctor_signature_path) : '' }}" alt="Doctor Signature" class="h-20 border border-gray-300 dark:border-gray-600 rounded">
                </div>

                <input type="hidden" id="remove_signature" name="remove_signature" value="0">

                <div class="relative">
                    <input type="file" id="doctor_signature" name="doctor_signature" accept="image/png,image/jpeg,image/jpg" class="hidden">
                    <label for="doctor_signature" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg cursor-pointer transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        Choose File
                    </label>
                </div>
                @error('doctor_signature')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const fileInput = document.getElementById('doctor_signature');
                        const previewContainer = document.getElementById('signature-preview');
                        const previewImage = document.getElementById('signature-image');
                        const removeButton = document.getElementById('remove-signature');
                        const removeInput = document.getElementById('remove_signature');

                        // Preview image on file select
                        fileInput.addEventListener('change', function(e) {
                            const file = e.target.files[0];
                            if (file) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    previewImage.src = e.target.result;
                                    previewContainer.style.display = 'block';
                                    removeInput.value = '0';
                                };
                                reader.readAsDataURL(file);
                            }
                        });

                        // Remove signature
                        removeButton.addEventListener('click', function() {
                            previewContainer.style.display = 'none';
                            previewImage.src = '';
                            fileInput.value = '';
                            removeInput.value = '1';
                        });
                    });
                </script>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
