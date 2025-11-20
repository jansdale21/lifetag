@extends('layouts.parent')

@section('title', 'Confirm Child Link')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('parent.children.link-search') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Search
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Confirm Child Identity</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Please verify that this is your child before linking</p>
    </div>

    @if(session('error'))
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
            <div class="flex">
                <svg class="h-5 w-5 text-red-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="ml-3 text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Patient Preview Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
            <h2 class="text-lg font-semibold text-white flex items-center">
                <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                </svg>
                Patient Information
            </h2>
        </div>

        <div class="p-6">
            <div class="flex items-center mb-6">
                <x-avatar :name="$patient->first_name . ' ' . $patient->last_name" size="2xl" />
                <div class="ml-6">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ $patient->first_name }} {{ $patient->last_name }}
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">
                        Patient ID: #{{ str_pad($patient->id, 6, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <svg class="h-5 w-5 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Date of Birth</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $patient->date_of_birth->format('F d, Y') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <svg class="h-5 w-5 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Age</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $patient->date_of_birth->age }} years old
                        </p>
                    </div>
                </div>

                <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                    <svg class="h-5 w-5 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Gender</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ ucfirst($patient->gender) }}
                        </p>
                    </div>
                </div>

                @if($patient->blood_type)
                    <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                        <svg class="h-5 w-5 text-gray-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        <div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Blood Type</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $patient->blood_type }}
                            </p>
                        </div>
                    </div>
                @endif

                @if($patient->nfcTag)
                    <div class="flex items-center p-3 bg-green-50 dark:bg-green-900/20 rounded-lg md:col-span-2">
                        <svg class="h-5 w-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <div>
                            <p class="text-xs text-green-600 dark:text-green-400">NFC Tag UID</p>
                            <p class="text-sm font-mono font-medium text-green-700 dark:text-green-300">
                                {{ $patient->nfcTag->tag_uid }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Warning Box -->
    <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-yellow-600 dark:text-yellow-400 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="text-sm text-yellow-800 dark:text-yellow-300">
                <p class="font-medium mb-1">Important Notice:</p>
                <p>
                    If you confirm this is your child, an OTP (One-Time Password) will be sent to the email address registered with this patient's account
                    @if($patient->parent_email)
                        <strong>({{ $patient->parent_email }})</strong>
                    @else
                        <strong class="text-red-600">(No email on file - please contact clinic)</strong>
                    @endif
                    . You must have access to this email to complete the verification.
                </p>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4">
        <form action="{{ route('parent.children.request-link-otp', $patient) }}" method="POST" class="flex-1">
            @csrf
            <button type="submit" class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Yes, This is My Child
            </button>
        </form>
        <a href="{{ route('parent.children.link-search') }}" class="flex-1 px-6 py-3 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-medium rounded-lg text-center transition-colors">
            No, Search Again
        </a>
    </div>

    <!-- Privacy Notice -->
    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-900/50 rounded-lg">
        <div class="flex items-start text-xs text-gray-600 dark:text-gray-400">
            <svg class="h-4 w-4 text-gray-400 mt-0.5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <p>
                Your privacy is important to us. We will only send the OTP to the registered email address. 
                If you don't have access to this email, please contact the clinic to update the contact information.
            </p>
        </div>
    </div>
</div>
@endsection
