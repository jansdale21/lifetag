@extends('layouts.admin')

@section('title', 'Add Inventory Item')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Add Inventory Item</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Add a new medicine, vitamin, or vaccine to inventory
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.inventory.index')">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Inventory
        </x-button>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.inventory.store') }}" class="space-y-6">
        @csrf

        @include('admin.inventory._form')

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <x-button variant="secondary" :href="route('admin.inventory.index')" type="button">
                Cancel
            </x-button>
            <x-button variant="primary" type="submit">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Add Item
            </x-button>
        </div>
    </form>
</div>
@endsection
