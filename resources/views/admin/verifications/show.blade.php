@extends('layouts.admin')

@section('title', 'Verification Request Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('admin.verifications.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Back to Verifications
        </a>
    </div>

    <!-- Verification Details Card -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-700">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Verification Request</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Review the details before approving or rejecting</p>
        </div>

        <div class="p-6 space-y-6">
            <!-- Status -->
            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Current Status</h3>
                @php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
                        'verified' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
                        'rejected' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
                    ];
                @endphp
                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full {{ $statusColors[$link->verification_status] ?? '' }}">
                    {{ ucfirst($link->verification_status) }}
                </span>
            </div>

            <!-- Parent Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-blue-900 dark:text-blue-300 mb-3">Parent Information</h3>
                    @if($link->parent)
                        <dl class="space-y-2">
                            <div>
                                <dt class="text-xs text-blue-700 dark:text-blue-400">Name</dt>
                                <dd class="text-sm font-medium text-blue-900 dark:text-blue-100">{{ $link->parent->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-blue-700 dark:text-blue-400">Email</dt>
                                <dd class="text-sm font-medium text-blue-900 dark:text-blue-100">{{ $link->parent->email }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-blue-700 dark:text-blue-400">Account Created</dt>
                                <dd class="text-sm font-medium text-blue-900 dark:text-blue-100">{{ $link->parent->created_at->format('M d, Y') }}</dd>
                            </div>
                        </dl>
                    @else
                        <p class="text-sm text-blue-700 dark:text-blue-400">Parent account deleted</p>
                    @endif
                </div>

                <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg">
                    <h3 class="text-sm font-medium text-purple-900 dark:text-purple-300 mb-3">Patient Information</h3>
                    @if($link->patient)
                        <dl class="space-y-2">
                            <div>
                                <dt class="text-xs text-purple-700 dark:text-purple-400">Name</dt>
                                <dd class="text-sm font-medium text-purple-900 dark:text-purple-100">
                                    {{ $link->patient->first_name }} {{ $link->patient->last_name }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-purple-700 dark:text-purple-400">Date of Birth</dt>
                                <dd class="text-sm font-medium text-purple-900 dark:text-purple-100">
                                    {{ $link->patient->date_of_birth?->format('M d, Y') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs text-purple-700 dark:text-purple-400">Patient ID</dt>
                                <dd class="text-sm font-medium text-purple-900 dark:text-purple-100">#{{ $link->patient->id }}</dd>
                            </div>
                        </dl>
                    @else
                        <p class="text-sm text-purple-700 dark:text-purple-400">Patient record deleted</p>
                    @endif
                </div>
            </div>

            <!-- Request Details -->
            <div>
                <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-3">Request Details</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-xs text-gray-500 dark:text-gray-400">Requested On</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-white">{{ $link->created_at->format('M d, Y h:i A') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-gray-500 dark:text-gray-400">Time Ago</dt>
                        <dd class="text-sm font-medium text-gray-900 dark:text-white">{{ $link->created_at->diffForHumans() }}</dd>
                    </div>
                    @if($link->verification_status !== 'pending')
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Verified/Rejected By</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $link->verifiedBy?->name ?? 'N/A' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-500 dark:text-gray-400">Verified/Rejected At</dt>
                            <dd class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $link->verified_at?->format('M d, Y h:i A') ?? 'N/A' }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Actions -->
            @if($link->verification_status === 'pending')
                <div class="flex items-center gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <form action="{{ route('admin.verifications.approve', $link) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Approve Verification
                        </button>
                    </form>

                    <form action="{{ route('admin.verifications.reject', $link) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Reject Request
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
