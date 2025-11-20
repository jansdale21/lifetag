@extends('layouts.admin')

@section('title', 'Edit Patient')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Patient</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Update patient information and manage parent links
            </p>
        </div>
        <div class="flex items-center gap-2">
            <x-button variant="secondary" :href="route('admin.patients.show', $patient)">
                <x-icon.eye />
                View
            </x-button>
            <x-button variant="secondary" :href="route('admin.patients.index')">
                <x-icon.arrow direction="left" />
                Back
            </x-button>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('admin.patients.update', $patient) }}" class="space-y-6">
        @csrf
        @method('PUT')

        @include('admin.patients._form')

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-3 rounded-lg bg-white p-6 shadow dark:bg-gray-800">
            <x-button variant="secondary" :href="route('admin.patients.show', $patient)" type="button">
                Cancel
            </x-button>
            <x-button variant="primary" type="submit">
                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Update Patient
            </x-button>
        </div>
    </form>
</div>
@endsection
