@extends('layouts.admin')

@section('title', 'Inventory Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Inventory Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Manage medicines, vitamins, and vaccines inventory
            </p>
        </div>
        <div class="flex gap-2">
            <x-button variant="secondary" :href="route('admin.inventory.trashed')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Trash
            </x-button>
            <x-button variant="secondary" :href="route('admin.inventory.low-stock')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                Low Stock ({{ $counts['low_stock'] }})
            </x-button>
            <x-button variant="secondary" :href="route('admin.inventory.expiring')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Expiring Soon ({{ $counts['expiring_soon'] }})
            </x-button>
            <x-button :href="route('admin.inventory.create')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add Item
            </x-button>
        </div>
    </div>

    <!-- Alert Stats -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
            <div class="flex items-center gap-3">
                <div class="rounded-full bg-red-100 p-2 dark:bg-red-900/50">
                    <svg class="size-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-red-900 dark:text-red-100">{{ $counts['out_of_stock'] }}</p>
                    <p class="text-sm text-red-700 dark:text-red-300">Out of Stock</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
            <div class="flex items-center gap-3">
                <div class="rounded-full bg-yellow-100 p-2 dark:bg-yellow-900/50">
                    <svg class="size-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-yellow-900 dark:text-yellow-100">{{ $counts['low_stock'] }}</p>
                    <p class="text-sm text-yellow-700 dark:text-yellow-300">Low Stock</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg bg-orange-50 p-4 dark:bg-orange-900/20">
            <div class="flex items-center gap-3">
                <div class="rounded-full bg-orange-100 p-2 dark:bg-orange-900/50">
                    <svg class="size-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-orange-900 dark:text-orange-100">{{ $counts['expiring_soon'] }}</p>
                    <p class="text-sm text-orange-700 dark:text-orange-300">Expiring Soon</p>
                </div>
            </div>
        </div>

        <div class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
            <div class="flex items-center gap-3">
                <div class="rounded-full bg-red-100 p-2 dark:bg-red-900/50">
                    <svg class="size-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-red-900 dark:text-red-100">{{ $counts['expired'] }}</p>
                    <p class="text-sm text-red-700 dark:text-red-300">Expired</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <form method="GET" action="{{ route('admin.inventory.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <!-- Search -->
                <x-form.input
                    name="search"
                    label="Search"
                    placeholder="Name, brand, generic name..."
                    :value="request('search')"
                />

                <!-- Type Filter -->
                <x-form.input
                    name="type"
                    label="Type"
                    type="select"
                >
                    <option value="">All Types</option>
                    <option value="medicine" {{ request('type') === 'medicine' ? 'selected' : '' }}>Medicine</option>
                    <option value="vitamin" {{ request('type') === 'vitamin' ? 'selected' : '' }}>Vitamin</option>
                    <option value="vaccine" {{ request('type') === 'vaccine' ? 'selected' : '' }}>Vaccine</option>
                </x-form.input>

                <!-- Stock Status Filter -->
                <x-form.input
                    name="stock_status"
                    label="Stock Status"
                    type="select"
                >
                    <option value="">All Status</option>
                    <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock</option>
                    <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Out of Stock</option>
                    <option value="expiring" {{ request('stock_status') === 'expiring' ? 'selected' : '' }}>Expiring Soon</option>
                    <option value="expired" {{ request('stock_status') === 'expired' ? 'selected' : '' }}>Expired</option>
                </x-form.input>

                <!-- Active/Inactive -->
                <div class="flex items-end">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="show_inactive" value="1" {{ request('show_inactive') ? 'checked' : '' }} class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700">
                        <span class="text-sm text-gray-700 dark:text-gray-300">Show Inactive</span>
                    </label>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <x-button type="submit">
                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search
                </x-button>
                <x-button type="button" variant="secondary" onclick="window.location.href='{{ route('admin.inventory.index') }}'">
                    Clear
                </x-button>
            </div>
        </form>
    </div>

    <!-- Inventory Items Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Item</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Supplier</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Stock</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Batch/Expiry</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($items as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $item->name }}
                                </div>
                                @if($item->brand)
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $item->brand }} @if($item->strength) - {{ $item->strength }}@endif
                                    </div>
                                @endif
                                @if($item->generic_name)
                                    <div class="text-xs text-gray-400 dark:text-gray-500">
                                        Generic: {{ $item->generic_name }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($item->supplier_name)
                                    <div class="text-sm text-gray-900 dark:text-white">
                                        {{ $item->supplier_name }}
                                    </div>
                                @endif
                                @if($item->supplier_contact)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $item->supplier_contact }}
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400 dark:text-gray-500">N/A</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                    {{ $item->type === 'medicine' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300' : '' }}
                                    {{ $item->type === 'vitamin' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : '' }}
                                    {{ $item->type === 'vaccine' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300' : '' }}">
                                    {{ ucfirst($item->type) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold
                                    {{ $item->stock_status === 'out_of_stock' ? 'text-red-600 dark:text-red-400' : '' }}
                                    {{ $item->stock_status === 'low_stock' ? 'text-yellow-600 dark:text-yellow-400' : '' }}
                                    {{ $item->stock_status === 'in_stock' ? 'text-green-600 dark:text-green-400' : '' }}">
                                    {{ $item->quantity_in_stock }} {{ $item->unit }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    Min: {{ $item->minimum_stock_level }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->batch_number)
                                    <div class="text-sm text-gray-900 dark:text-white">
                                        Batch: {{ $item->batch_number }}
                                    </div>
                                @endif
                                @if($item->expiry_date)
                                    <div class="text-xs
                                        {{ $item->is_expired ? 'font-semibold text-red-600 dark:text-red-400' : '' }}
                                        {{ $item->is_expiring_soon ? 'font-semibold text-orange-600 dark:text-orange-400' : 'text-gray-500 dark:text-gray-400' }}">
                                        Exp: {{ $item->expiry_date->format('M d, Y') }}
                                        @if($item->is_expiring_soon && !$item->is_expired)
                                            ({{ $item->days_until_expiry }} days)
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($item->selling_price)
                                    <div class="text-sm text-gray-900 dark:text-white">
                                        ₱{{ number_format($item->selling_price, 2) }}
                                    </div>
                                @endif
                                @if($item->unit_cost)
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        Cost: ₱{{ number_format($item->unit_cost, 2) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @if($item->is_expired)
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-900 dark:text-red-300">Expired</span>
                                    @endif
                                    @if($item->quantity_in_stock === 0 && !$item->is_expired)
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-900 dark:text-red-300">Out of Stock</span>
                                    @elseif($item->is_low_stock && !$item->is_expired)
                                        <span class="inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Low Stock</span>
                                    @endif
                                    @if($item->is_expiring_soon && !$item->is_expired)
                                        <span class="inline-flex items-center rounded-full bg-orange-100 px-2.5 py-0.5 text-xs font-medium text-orange-800 dark:bg-orange-900 dark:text-orange-300">Expiring Soon</span>
                                    @endif
                                    @if(!$item->is_active)
                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:bg-gray-900 dark:text-gray-300">Inactive</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.inventory.show', $item) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">View</a>
                                    <a href="{{ route('admin.inventory.edit', $item) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">Edit</a>
                                    <form id="delete-inventory-{{ $item->id }}" action="{{ route('admin.inventory.destroy', $item) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="showConfirmModal('delete-inventory-{{ $item->id }}', 'Delete {{ $item->name }}?', 'This item will be moved to trash and can be restored later.', 'red')" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">No inventory items found</p>
                                    <a href="{{ route('admin.inventory.create') }}" class="mt-2 text-sm text-blue-600 hover:text-blue-500 dark:text-blue-400">
                                        Add your first item
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($items->hasPages())
            <div class="border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                {{ $items->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
