@extends('layouts.admin')

@section('title', 'Inventory Item Details')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="space-y-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                    {{ $inventoryItem->full_name }}
                </h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    {{ ucfirst($inventoryItem->type) }} • Created {{ $inventoryItem->created_at->format('M d, Y') }}
                </p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-2">
            <x-button variant="secondary" :href="route('admin.inventory.index')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Inventory
            </x-button>
            <x-button :href="route('admin.inventory.edit', $inventoryItem)">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Item
            </x-button>
            <x-button variant="primary" onclick="document.getElementById('adjustStockModal').classList.remove('hidden')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                </svg>
                Adjust Stock
            </x-button>
            @if($inventoryItem->quantity_in_stock > 0)
                <x-button variant="secondary" onclick="document.getElementById('markDamagedModal').classList.remove('hidden')">
                    Mark Damaged
                </x-button>
            @endif
            @if($inventoryItem->expiry_date && !$inventoryItem->is_expired)
                <x-button variant="secondary" onclick="document.getElementById('markExpiredModal').classList.remove('hidden')">
                    Mark Expired
                </x-button>
            @endif
        </div>

        <!-- Status Alerts -->
        @if($inventoryItem->is_expired)
            <div class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                <div class="flex items-center gap-3">
                    <svg class="size-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-red-900 dark:text-red-100">Item Expired</p>
                        <p class="text-sm text-red-700 dark:text-red-300">This item expired on {{ $inventoryItem->expiry_date->format('M d, Y') }}. Remove from active inventory.</p>
                    </div>
                </div>
            </div>
        @elseif($inventoryItem->quantity_in_stock === 0)
            <div class="rounded-lg bg-red-50 p-4 dark:bg-red-900/20">
                <div class="flex items-center gap-3">
                    <svg class="size-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-red-900 dark:text-red-100">Out of Stock</p>
                        <p class="text-sm text-red-700 dark:text-red-300">This item is currently out of stock. Reorder immediately.</p>
                    </div>
                </div>
            </div>
        @elseif($inventoryItem->is_low_stock)
            <div class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/20">
                <div class="flex items-center gap-3">
                    <svg class="size-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-yellow-900 dark:text-yellow-100">Low Stock Alert</p>
                        <p class="text-sm text-yellow-700 dark:text-yellow-300">Stock level ({{ $inventoryItem->quantity_in_stock }}) is at or below minimum threshold ({{ $inventoryItem->minimum_stock_level }}).</p>
                    </div>
                </div>
            </div>
        @endif

        @if($inventoryItem->is_expiring_soon && !$inventoryItem->is_expired)
            <div class="rounded-lg bg-orange-50 p-4 dark:bg-orange-900/20">
                <div class="flex items-center gap-3">
                    <svg class="size-6 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-orange-900 dark:text-orange-100">Expiring Soon</p>
                        <p class="text-sm text-orange-700 dark:text-orange-300">This item will expire in {{ $inventoryItem->days_until_expiry }} days ({{ $inventoryItem->expiry_date->format('M d, Y') }}).</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Left Column: Item Details -->
        <div class="space-y-6 lg:col-span-2">
            <!-- Basic Information -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Type</dt>
                        <dd class="mt-1">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium
                                {{ $inventoryItem->type === 'medicine' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300' : '' }}
                                {{ $inventoryItem->type === 'vitamin' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : '' }}
                                {{ $inventoryItem->type === 'vaccine' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300' : '' }}">
                                {{ ucfirst($inventoryItem->type) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Category</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->category ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Item Name</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Brand</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->brand ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Generic Name</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->generic_name ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Dosage Form</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->dosage_form ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Strength</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->strength ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Unit</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->unit }}</dd>
                    </div>
                </dl>
                @if($inventoryItem->description)
                    <div class="mt-4">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->description }}</dd>
                    </div>
                @endif
            </div>

            <!-- Stock Information -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Stock Information</h2>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Current Stock</dt>
                        <dd class="mt-1 text-2xl font-bold
                            {{ $inventoryItem->stock_status === 'out_of_stock' ? 'text-red-600 dark:text-red-400' : '' }}
                            {{ $inventoryItem->stock_status === 'low_stock' ? 'text-yellow-600 dark:text-yellow-400' : '' }}
                            {{ $inventoryItem->stock_status === 'in_stock' ? 'text-green-600 dark:text-green-400' : '' }}">
                            {{ $inventoryItem->quantity_in_stock }} {{ $inventoryItem->unit }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Minimum Stock Level</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->minimum_stock_level }} {{ $inventoryItem->unit }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Batch Number</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->batch_number ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Manufacture Date</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $inventoryItem->manufacture_date ? $inventoryItem->manufacture_date->format('M d, Y') : 'N/A' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Expiry Date</dt>
                        <dd class="mt-1 text-sm
                            {{ $inventoryItem->is_expired ? 'font-semibold text-red-600 dark:text-red-400' : '' }}
                            {{ $inventoryItem->is_expiring_soon ? 'font-semibold text-orange-600 dark:text-orange-400' : 'text-gray-900 dark:text-white' }}">
                            {{ $inventoryItem->expiry_date ? $inventoryItem->expiry_date->format('M d, Y') : 'N/A' }}
                            @if($inventoryItem->days_until_expiry !== null)
                                <span class="text-xs">({{ $inventoryItem->days_until_expiry > 0 ? $inventoryItem->days_until_expiry . ' days' : 'Expired' }})</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Pricing -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Pricing</h2>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Unit Cost</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $inventoryItem->unit_cost ? '₱' . number_format($inventoryItem->unit_cost, 2) : 'N/A' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Selling Price</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $inventoryItem->selling_price ? '₱' . number_format($inventoryItem->selling_price, 2) : 'N/A' }}
                        </dd>
                    </div>
                    @if($inventoryItem->unit_cost && $inventoryItem->selling_price)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Profit Margin</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                ₱{{ number_format($inventoryItem->selling_price - $inventoryItem->unit_cost, 2) }}
                                ({{ number_format((($inventoryItem->selling_price - $inventoryItem->unit_cost) / $inventoryItem->unit_cost) * 100, 1) }}%)
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Stock Value</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                ₱{{ number_format($inventoryItem->quantity_in_stock * $inventoryItem->unit_cost, 2) }}
                            </dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Supplier Information -->
            @if($inventoryItem->supplier_name || $inventoryItem->supplier_contact)
                <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Supplier Information</h2>
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Supplier Name</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->supplier_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Contact</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->supplier_contact ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            @endif

            <!-- Storage & Handling -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Storage & Handling</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Storage Location</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->storage_location ?? 'N/A' }}</dd>
                    </div>
                    @if($inventoryItem->storage_requirements)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Storage Requirements</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->storage_requirements }}</dd>
                        </div>
                    @endif
                    @if($inventoryItem->handling_instructions)
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Handling Instructions</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $inventoryItem->handling_instructions }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <!-- Recent Movements -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Stock Movements</h2>
                    <a href="{{ route('admin.inventory.movements', $inventoryItem) }}" class="text-sm text-blue-600 hover:text-blue-500 dark:text-blue-400">
                        View All
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Date</th>
                                <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Type</th>
                                <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Quantity</th>
                                <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">Stock</th>
                                <th class="px-4 py-2 text-left text-xs font-medium uppercase text-gray-500 dark:text-gray-400">By</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($movements as $movement)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ $movement->transaction_date->format('M d, Y') }}
                                    </td>
                                    <td class="px-4 py-2">
                                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium
                                            {{ $movement->movement_type_color === 'green' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : '' }}
                                            {{ $movement->movement_type_color === 'blue' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300' : '' }}
                                            {{ $movement->movement_type_color === 'red' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' : '' }}
                                            {{ $movement->movement_type_color === 'yellow' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : '' }}
                                            {{ $movement->movement_type_color === 'orange' ? 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300' : '' }}">
                                            {{ $movement->movement_type_label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-sm font-medium
                                        {{ $movement->quantity > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">
                                        {{ $movement->quantity_before }} → {{ $movement->quantity_after }}
                                    </td>
                                    <td class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $movement->performer->name ?? 'System' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No stock movements recorded
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Status & Settings -->
        <div class="space-y-6">
            <!-- Status -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Status</h2>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Active</span>
                        <span class="text-sm font-medium {{ $inventoryItem->is_active ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                            {{ $inventoryItem->is_active ? 'Yes' : 'No' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Requires Prescription</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">
                            {{ $inventoryItem->requires_prescription ? 'Yes' : 'No' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Controlled Substance</span>
                        <span class="text-sm font-medium {{ $inventoryItem->is_controlled_substance ? 'text-red-600 dark:text-red-400' : 'text-gray-900 dark:text-white' }}">
                            {{ $inventoryItem->is_controlled_substance ? 'Yes' : 'No' }}
                        </span>
                    </div>
                </div>
            </div>

            @if($inventoryItem->notes)
                <!-- Notes -->
                <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Internal Notes</h2>
                    <p class="text-sm text-gray-900 dark:text-white">{{ $inventoryItem->notes }}</p>
                </div>
            @endif

            <!-- Metadata -->
            <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Record Information</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created By</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $inventoryItem->creator->name ?? 'Unknown' }}
                            <span class="text-gray-500 dark:text-gray-400">on {{ $inventoryItem->created_at->format('M d, Y') }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated By</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ $inventoryItem->updater->name ?? 'Unknown' }}
                            <span class="text-gray-500 dark:text-gray-400">on {{ $inventoryItem->updated_at->format('M d, Y') }}</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Adjust Stock Modal -->
<div id="adjustStockModal" class="fixed inset-0 z-50 hidden overflow-y-auto backdrop-blur-sm" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800" onclick="event.stopPropagation()">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Adjust Stock</h3>
            <form method="POST" action="{{ route('admin.inventory.adjust-stock', $inventoryItem) }}">
                @csrf
                <div class="space-y-4">
                    <x-form.input
                        name="adjustment_type"
                        label="Adjustment Type"
                        type="select"
                        required
                    >
                        <option value="">Select Type</option>
                        <option value="add">Add Stock (Received)</option>
                        <option value="remove">Remove Stock (Dispensed)</option>
                        <option value="set">Set Stock (Manual Count)</option>
                    </x-form.input>

                    <x-form.input
                        name="quantity"
                        label="Quantity"
                        type="number"
                        min="0"
                        required
                    />

                    <x-form.input
                        name="reason"
                        label="Reason"
                        type="textarea"
                        placeholder="Why is this adjustment being made?"
                        required
                        rows="3"
                    />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-button type="button" variant="secondary" onclick="document.getElementById('adjustStockModal').classList.add('hidden')">
                        Cancel
                    </x-button>
                    <x-button type="submit">
                        Adjust Stock
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Mark Damaged Modal -->
<div id="markDamagedModal" class="fixed inset-0 z-50 hidden overflow-y-auto backdrop-blur-sm" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800" onclick="event.stopPropagation()">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Mark Items as Damaged</h3>
            <form method="POST" action="{{ route('admin.inventory.mark-damaged', $inventoryItem) }}">
                @csrf
                <div class="space-y-4">
                    <x-form.input
                        name="quantity"
                        label="Quantity Damaged"
                        type="number"
                        min="1"
                        max="{{ $inventoryItem->quantity_in_stock }}"
                        required
                    />

                    <x-form.input
                        name="reason"
                        label="Reason/Description"
                        type="textarea"
                        placeholder="Describe the damage"
                        required
                        rows="3"
                    />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-button type="button" variant="secondary" onclick="document.getElementById('markDamagedModal').classList.add('hidden')">
                        Cancel
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Mark as Damaged
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Mark Expired Modal -->
<div id="markExpiredModal" class="fixed inset-0 z-50 hidden overflow-y-auto backdrop-blur-sm" onclick="if(event.target === this) this.classList.add('hidden')">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="relative w-full max-w-md rounded-lg bg-white p-6 shadow-xl dark:bg-gray-800" onclick="event.stopPropagation()">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Mark Items as Expired</h3>
            <form method="POST" action="{{ route('admin.inventory.mark-expired', $inventoryItem) }}">
                @csrf
                <div class="space-y-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Mark all or part of this batch as expired and remove from active inventory.
                    </p>

                    <x-form.input
                        name="quantity"
                        label="Quantity to Mark as Expired (leave empty for all)"
                        type="number"
                        min="1"
                        max="{{ $inventoryItem->quantity_in_stock }}"
                        placeholder="Leave blank to mark all {{ $inventoryItem->quantity_in_stock }} items"
                    />
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <x-button type="button" variant="secondary" onclick="document.getElementById('markExpiredModal').classList.add('hidden')">
                        Cancel
                    </x-button>
                    <x-button type="submit" variant="primary">
                        Mark as Expired
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
