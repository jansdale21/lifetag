@extends('layouts.admin')

@section('title', 'Account Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Account Details</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                View detailed information for this user account
            </p>
        </div>
        <div class="flex gap-2">
            <x-button variant="secondary" :href="route('admin.accounts.index')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Accounts
            </x-button>
            <x-button :href="route('admin.accounts.edit', $account)">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Account
            </x-button>
        </div>
    </div>

    <!-- Account Information -->
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <h2 class="mb-6 text-lg font-semibold text-gray-900 dark:text-white">Account Information</h2>
        
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <!-- Avatar -->
            <div class="md:col-span-2">
                <div class="flex items-center gap-4">
                    <x-avatar :name="$account->name" size="xl" />
                    <div class="min-w-0">
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $account->name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $account->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Role -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Role</label>
                <div class="mt-1">
                    <x-role-badge :role="$account->role" />
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Account Status</label>
                <div class="mt-1">
                    <x-status-badge :active="$account->is_active" />
                </div>
            </div>

            <!-- Contact Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Contact Number</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $account->contact_number ?? 'Not provided' }}</p>
            </div>

            <!-- Last Login -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Last Login</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                    {{ $account->last_login_at ? $account->last_login_at->format('M d, Y g:i A') : 'Never logged in' }}
                </p>
            </div>

            <!-- Account Created -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Account Created</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $account->created_at->format('M d, Y') }}</p>
            </div>

            <!-- Last Updated -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Last Updated</label>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $account->updated_at->diffForHumans() }}</p>
            </div>
        </div>
    </div>

    <!-- Linked Patients (for Parent role) -->
    @if($account->role === 'parent')
        <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <h2 class="mb-6 text-lg font-semibold text-gray-900 dark:text-white">Linked Children</h2>
            
            @if($account->linkedPatients->isEmpty())
                <div class="rounded-lg border-2 border-dashed border-gray-300 p-12 text-center dark:border-gray-600">
                    <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <h3 class="mt-4 text-sm font-medium text-gray-900 dark:text-white">No linked children</h3>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        This parent account has not been linked to any children yet.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($account->linkedPatients as $patient)
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                                    <span class="font-semibold">
                                        {{ strtoupper(substr($patient->first_name, 0, 1) . substr($patient->last_name, 0, 1)) }}
                                    </span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $patient->first_name }} {{ $patient->last_name }}
                                    </h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $patient->date_of_birth->format('M d, Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <x-button size="sm" variant="secondary" :href="route('admin.patients.show', $patient)" class="w-full">
                                    View Details
                                </x-button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="flex gap-2">
        <form action="{{ route('admin.accounts.toggleStatus', $account) }}" method="POST" class="inline">
            @csrf
            @method('PATCH')
            <x-button variant="secondary" type="submit">
                {{ $account->is_active ? 'Deactivate Account' : 'Activate Account' }}
            </x-button>
        </form>
        
        @if($account->id !== auth()->id())
            <form id="delete-account-{{ $account->id }}" action="{{ route('admin.accounts.destroy', $account) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <x-button variant="danger" type="button" onclick="showConfirmModal('delete-account-{{ $account->id }}', 'Delete {{ $account->name }}?', 'This account will be moved to trash and can be restored later.', 'red')">
                    Delete Account
                </x-button>
            </form>
        @endif
    </div>
</div>
@endsection
