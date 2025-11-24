@extends('layouts.app')

@section('title', 'Audit Log Details')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <a href="{{ route('admin.audit-logs.index') }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 mb-4 inline-block">
            &larr; Back to Audit Logs
        </a>
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Audit Log Details</h1>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Timestamp</h3>
                <p class="text-lg text-gray-900 dark:text-white">{{ $auditLog->created_at->format('M d, Y H:i:s') }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">User</h3>
                <p class="text-lg text-gray-900 dark:text-white">{{ $auditLog->user?->name ?? 'System' }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Action</h3>
                <p class="text-lg">
                    <span class="px-3 py-1 rounded-full
                        @if($auditLog->action === 'created') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                        @elseif($auditLog->action === 'updated') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                        @elseif($auditLog->action === 'deleted') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                        @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                        @endif">
                        {{ ucfirst($auditLog->action) }}
                    </span>
                </p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Model</h3>
                <p class="text-lg text-gray-900 dark:text-white">{{ class_basename($auditLog->model_type) }} (ID: {{ $auditLog->model_id }})</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">IP Address</h3>
                <p class="text-lg text-gray-900 dark:text-white">{{ $auditLog->ip_address }}</p>
            </div>

            <div>
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">User Agent</h3>
                <p class="text-sm text-gray-900 dark:text-white break-all">{{ $auditLog->user_agent }}</p>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Description</h3>
            <p class="text-gray-900 dark:text-white">{{ $auditLog->description }}</p>
        </div>

        @if($auditLog->old_values && count($auditLog->old_values) > 0)
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Old Values</h3>
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 overflow-x-auto">
                    <pre class="text-sm text-gray-900 dark:text-gray-300">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
        @endif

        @if($auditLog->new_values && count($auditLog->new_values) > 0)
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">New Values</h3>
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 overflow-x-auto">
                    <pre class="text-sm text-gray-900 dark:text-gray-300">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
