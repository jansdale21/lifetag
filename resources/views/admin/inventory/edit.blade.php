@extends('layouts.admin')

@section('title', 'Edit Inventory Item')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Inventory Item</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Update {{ $inventoryItem->name }} details
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.inventory.show', $inventoryItem)">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Item
        </x-button>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.inventory.update', $inventoryItem) }}" class="space-y-6">
        @csrf
        @method('PUT')

        @include('admin.inventory._form', ['inventoryItem' => $inventoryItem])

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <x-button variant="secondary" :href="route('admin.inventory.show', $inventoryItem)" type="button">
                Cancel
            </x-button>
            <x-button variant="primary" type="submit">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Update Item
            </x-button>
        </div>
    </form>
</div>
@endsection
