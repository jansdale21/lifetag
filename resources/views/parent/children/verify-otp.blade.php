@extends('layouts.parent')

@section('title', 'Verify OTP')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-md">
    <div class="mb-6">
        <a href="{{ route('parent.children.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to My Children
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Verify Your Identity</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Enter the OTP sent to your email to complete the linking process</p>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <div class="flex">
                <svg class="h-5 w-5 text-green-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="ml-3 text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
            </div>
        </div>
    @endif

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

    <!-- Patient Info Card -->
    <div class="mb-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
        <div class="flex items-center">
            <x-avatar :name="$patient->first_name . ' ' . $patient->last_name" size="md" />
            <div class="ml-3">
                <p class="text-sm font-medium text-blue-900 dark:text-blue-100">Linking Child:</p>
                <p class="text-lg font-bold text-blue-800 dark:text-blue-200">
                    {{ $patient->first_name }} {{ $patient->last_name }}
                </p>
            </div>
        </div>
    </div>

    <!-- OTP Form -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <form action="{{ route('parent.children.verify-otp', $patient) }}" method="POST" id="otp-form">
            @csrf

            <div class="mb-6">
                <label for="otp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 text-center">
                    Enter 6-Digit OTP <span class="text-red-500">*</span>
                </label>
                <input type="text" name="otp" id="otp" maxlength="6" pattern="[0-9]{6}" required
                    placeholder="000000"
                    class="w-full px-4 py-3 text-center text-2xl font-mono font-bold tracking-widest border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white @error('otp') border-red-500 @enderror"
                    autofocus>
                @error('otp')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400 text-center">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email Info -->
            <div class="mb-6 text-center">
                @if(session('success'))
                    {{-- Email shown in success message above --}}
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        The code will expire in 10 minutes
                    </p>
                @else
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        OTP sent to: <strong class="text-gray-900 dark:text-white">
                            @if($patient->parent_email)
                                {{ $patient->parent_email }}
                            @else
                                <span class="text-red-600">No email on file</span>
                            @endif
                        </strong>
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        The code will expire in 10 minutes
                    </p>
                @endif
            </div>

            <!-- Verify Button -->
            <button type="submit" class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center mb-3">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Verify and Link Child
            </button>
        </form>

        <!-- Resend OTP -->
        <form action="{{ route('parent.children.request-link-otp', $patient) }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="w-full px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors text-sm">
                <svg class="h-4 w-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Resend OTP
            </button>
        </form>
    </div>

    <!-- Help Section -->
    <div class="mt-6 bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Didn't receive the code?</h3>
        <ul class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
            <li class="flex items-start">
                <svg class="h-4 w-4 text-gray-400 mr-2 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                Check your spam or junk mail folder
            </li>
            <li class="flex items-start">
                <svg class="h-4 w-4 text-gray-400 mr-2 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                Wait a few moments and click "Resend OTP"
            </li>
            <li class="flex items-start">
                <svg class="h-4 w-4 text-gray-400 mr-2 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                Make sure the email address is correct: <strong class="text-gray-900 dark:text-white">{{ $patient->parent_email }}</strong>
            </li>
            <li class="flex items-start">
                <svg class="h-4 w-4 text-gray-400 mr-2 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                Contact the clinic if the email is incorrect
            </li>
        </ul>
    </div>

    <!-- Security Notice -->
    <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
        <div class="flex items-start text-xs text-yellow-800 dark:text-yellow-300">
            <svg class="h-4 w-4 text-yellow-600 dark:text-yellow-400 mt-0.5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <p>
                <strong>Security Tip:</strong> Never share your OTP with anyone. Clinic staff will never ask for your OTP via phone or email.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-format OTP input to digits only
    document.getElementById('otp').addEventListener('input', function(e) {
        this.value = this.value.replace(/\D/g, '');
    });
    
    // Auto-submit when 6 digits are entered
    document.getElementById('otp').addEventListener('input', function(e) {
        if (this.value.length === 6) {
            // Optional: Add a small delay for better UX
            setTimeout(() => {
                document.getElementById('otp-form').submit();
            }, 300);
        }
    });
</script>
@endpush
@endsection
