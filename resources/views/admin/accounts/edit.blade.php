@extends('layouts.admin')

@section('title', 'Edit Account')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Account</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Update account information for {{ $account->name }}
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.accounts.index')">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Accounts
        </x-button>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.accounts.update', $account) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.accounts._form')

        <div class="flex justify-end gap-4">
            <x-button variant="secondary" :href="route('admin.accounts.index')">
                Cancel
            </x-button>
            <x-button type="submit">
                Update Account
            </x-button>
        </div>
    </form>
</div>
@endsection
