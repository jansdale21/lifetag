@extends('layouts.parent')

@section('title', 'Link Child by NFC Tag')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="mb-6">
        <a href="{{ route('parent.children.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 flex items-center mb-4">
            <svg class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to My Children
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Link Child by NFC Tag</h1>
        <p class="mt-2 text-gray-600 dark:text-gray-400">Enter your child's NFC tag UID to link them to your account</p>
    </div>

    <!-- Info Box -->
    <div class="mb-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
        <div class="flex items-start">
            <svg class="h-5 w-5 text-blue-600 dark:text-blue-400 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-sm text-blue-800 dark:text-blue-300">
                <p class="font-medium mb-1">How to Find Your Child's NFC Tag UID:</p>
                <ul class="list-disc list-inside space-y-1">
                    <li>Use the <strong>NFC tag UID provided by your doctor</strong></li>
                    <li>Or scan your child's NFC tag using an <strong>NFC Tools app</strong> on your phone and copy the UID</li>
                    <li>Example format: <code class="bg-blue-100 dark:bg-blue-800 px-2 py-0.5 rounded">ABC123456789</code></li>
                    <li>If you need help, please contact the clinic for assistance</li>
                </ul>
            </div>
        </div>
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

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-8">
        <form action="{{ route('parent.children.search-by-tag') }}" method="POST">
            @csrf

            <!-- NFC Tag UID Input -->
            <div class="mb-6">
                <label for="tag_uid" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    NFC Tag UID <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" name="tag_uid" id="tag_uid" value="{{ old('tag_uid') }}" required
                        placeholder="Enter NFC tag UID (e.g., ABC123456789)"
                        class="w-full px-4 py-3 pl-12 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white text-lg @error('tag_uid') border-red-500 @enderror">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                </div>
                @error('tag_uid')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                    Enter the complete tag UID exactly as shown on the health card
                </p>
            </div>

            <!-- Search Button -->
            <button type="submit" class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Search for Child
            </button>
        </form>
    </div>

    <!-- Help Section -->
    <div class="mt-8 bg-gray-50 dark:bg-gray-900/50 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Need Help?</h3>
        <div class="space-y-3 text-sm text-gray-600 dark:text-gray-400">
            <div class="flex items-start">
                <svg class="h-5 w-5 text-gray-400 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Don't have the NFC tag UID?</p>
                    <p class="mt-1">Ask your doctor for the UID or use an NFC Tools app (available on iOS/Android) to scan your child's tag and view the UID.</p>
                </div>
            </div>
            <div class="flex items-start">
                <svg class="h-5 w-5 text-gray-400 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Child not registered yet?</p>
                    <p class="mt-1">
                        If your child doesn't have an NFC tag yet, you can 
                        <a href="{{ route('parent.children.create') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 underline">register them first</a>.
                    </p>
                </div>
            </div>
            <div class="flex items-start">
                <svg class="h-5 w-5 text-gray-400 mt-0.5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">Verification required</p>
                    <p class="mt-1">After finding your child, you'll need to verify your identity using an OTP sent to the email registered with your child's account.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
