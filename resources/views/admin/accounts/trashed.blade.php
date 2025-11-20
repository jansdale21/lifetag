@extends('layouts.admin')

@section('title', 'Trashed Accounts')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Trashed Accounts</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Restore or permanently delete user accounts
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.accounts.index')">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Accounts
        </x-button>
    </div>

    <!-- Trashed Accounts Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
        @if($users->isEmpty())
            <div class="p-12 text-center">
                <svg class="mx-auto size-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">No trashed accounts</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    Deleted accounts will appear here.
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Deleted At</th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :name="$user->name" size="md" class="bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400" />
                                        <div class="min-w-0 flex-1">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <x-badge variant="default">
                                        {{ ucfirst($user->role) }}
                                    </x-badge>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $user->deleted_at->diffForHumans() }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('admin.accounts.restore', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            <x-button size="sm" variant="secondary" type="submit">
                                                Restore
                                            </x-button>
                                        </form>
                                        <form action="{{ route('admin.accounts.forceDestroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to permanently delete this account? This action cannot be undone!')">
                                            @csrf
                                            @method('DELETE')
                                            <x-button size="sm" variant="danger" type="submit">
                                                Delete Forever
                                            </x-button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
