@extends('layouts.admin')

@section('title', 'Edit NFC Tag')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit NFC Tag</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Update NFC tag details for {{ $nfcTag->tag_uid }}
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.nfc-tags.show', $nfcTag)">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Tag Details
        </x-button>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
            <div class="flex">
                <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Validation Errors</h3>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700 dark:text-red-300">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Form -->
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <form method="POST" action="{{ route('admin.nfc-tags.update', $nfcTag) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.nfc-tags._form')

            <div class="flex justify-end gap-4">
                <x-button variant="secondary" :href="route('admin.nfc-tags.show', $nfcTag)">
                    Cancel
                </x-button>
                <x-button type="submit">
                    Update NFC Tag
                </x-button>
            </div>
        </form>
    </div>
</div>
@endsection
