@extends('layouts.admin')

@section('title', 'NFC Tag Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">NFC Tag Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Scan physical tags to add them to the system and assign to patients
            </p>
        </div>
        <div class="flex gap-2">
            <x-button variant="secondary" :href="route('admin.nfc-tags.trashed')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Trash
            </x-button>
            <x-button :href="route('admin.nfc-tags.create')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                Scan New Tag
            </x-button>
        </div>
    </div>

    <!-- Quick Start Guide -->
    <div class="rounded-lg border-2 border-blue-500 bg-blue-50 p-6 dark:bg-blue-900/20">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-200 mb-3">How NFC Tags Work</h3>
                <div class="space-y-3 text-sm text-blue-800 dark:text-blue-300">
                    <div class="flex items-start gap-2">
                        <span class="flex-shrink-0 flex h-6 w-6 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold dark:bg-blue-500">1</span>
                        <p><strong>Scan physical NFC tag</strong> → Your USB reader reads the tag's built-in UID (e.g., <code class="bg-blue-100 dark:bg-blue-800 px-1 rounded">65fda141</code>)</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="flex-shrink-0 flex h-6 w-6 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold dark:bg-blue-500">2</span>
                        <p><strong>Save to database</strong> → System creates a record with that UID</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="flex-shrink-0 flex h-6 w-6 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold dark:bg-blue-500">3</span>
                        <p><strong>Assign to patient</strong> → Link the tag to a specific patient</p>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="flex-shrink-0 flex h-6 w-6 items-center justify-center rounded-full bg-blue-600 text-white text-xs font-bold dark:bg-blue-500">4</span>
                        <p><strong>Done!</strong> → Patient can now use this tag for check-ins, appointments, etc.</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-2 text-sm">
                    <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-blue-700 dark:text-blue-300">Click "Scan New Tag" above to scan a physical tag and add it to the system.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <form method="GET" action="{{ route('admin.nfc-tags.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <!-- Search with Scan Button -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Search
                    </label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        placeholder="Tag UID or patient name..."
                        value="{{ request('search') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    />
                    <button
                        type="button"
                        class="mt-2 w-full px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors flex items-center justify-center gap-2"
                        id="scan-tag-search-btn"
                        title="Scan NFC tag to search">
                        <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                        </svg>
                        Scan
                    </button>
                </div>

                <!-- Status Filter -->
                <x-form.input
                    name="is_active"
                    label="Status"
                    type="select"
                >
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
                </x-form.input>

                <!-- Assignment Filter -->
                <x-form.input
                    name="assigned"
                    label="Assignment"
                    type="select"
                >
                    <option value="">All Tags</option>
                    <option value="1" {{ request('assigned') === '1' ? 'selected' : '' }}>Assigned</option>
                    <option value="0" {{ request('assigned') === '0' ? 'selected' : '' }}>Unassigned</option>
                </x-form.input>
            </div>

            <div class="flex flex-wrap gap-2">
                <x-button type="submit">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search
                </x-button>
                <x-button variant="secondary" :href="route('admin.nfc-tags.index')">
                    Clear Filters
                </x-button>
            </div>
        </form>
    </div>

    <!-- NFC Tags Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Tag UID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Assigned To</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Last Scanned</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($nfcTags as $tag)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <svg class="size-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    <span class="font-mono text-sm font-medium text-gray-900 dark:text-white">{{ $tag->tag_uid }}</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                @if($tag->patient)
                                    <a href="{{ route('admin.patients.show', $tag->patient) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400">
                                        {{ $tag->patient->first_name }} {{ $tag->patient->last_name }}
                                    </a>
                                @else
                                    <span class="text-gray-400">Unassigned</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <x-status-badge :active="$tag->is_active" />
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                @if($tag->last_scanned_at)
                                    <div>{{ $tag->last_scanned_at->diffForHumans() }}</div>
                                    <div class="text-xs text-gray-400">{{ $tag->last_scanned_at->format('M d, Y h:i A') }}</div>
                                @else
                                    <span class="text-gray-400">Never scanned</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.nfc-tags.show', $tag) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        View
                                    </a>
                                    <a href="{{ route('admin.nfc-tags.edit', $tag) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        Edit
                                    </a>
                                    <form id="delete-tag-{{ $tag->id }}" method="POST" action="{{ route('admin.nfc-tags.destroy', $tag) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="showConfirmModal('delete-tag-{{ $tag->id }}', 'Delete NFC tag {{ $tag->tag_uid }}?', 'This tag will be moved to trash and can be restored later.', 'red')" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                <p class="mt-4 text-lg font-semibold">No NFC tags found</p>
                                <p class="mt-2">Get started by creating a new NFC tag.</p>
                                <div class="mt-6">
                                    <x-button :href="route('admin.nfc-tags.create')">
                                        Create NFC Tag
                                    </x-button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($nfcTags->hasPages())
            <div class="border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                {{ $nfcTags->links() }}
            </div>
        @endif
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Tags</div>
            <div class="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">{{ $nfcTags->total() }}</div>
        </div>
        <div class="rounded-lg bg-green-50 p-4 shadow dark:bg-green-900/20">
            <div class="text-sm font-medium text-green-600 dark:text-green-400">Active</div>
            <div class="mt-1 text-2xl font-semibold text-green-900 dark:text-green-300">
                {{ \App\Models\NfcTag::where('is_active', true)->count() }}
            </div>
        </div>
        <div class="rounded-lg bg-blue-50 p-4 shadow dark:bg-blue-900/20">
            <div class="text-sm font-medium text-blue-600 dark:text-blue-400">Assigned</div>
            <div class="mt-1 text-2xl font-semibold text-blue-900 dark:text-blue-300">
                {{ \App\Models\NfcTag::whereNotNull('patient_id')->count() }}
            </div>
        </div>
        <div class="rounded-lg bg-yellow-50 p-4 shadow dark:bg-yellow-900/20">
            <div class="text-sm font-medium text-yellow-600 dark:text-yellow-400">Unassigned</div>
            <div class="mt-1 text-2xl font-semibold text-yellow-900 dark:text-yellow-300">
                {{ \App\Models\NfcTag::whereNull('patient_id')->count() }}
            </div>
        </div>
    </div>
</div>


@push('scripts')
<script>
    let ws = null;
    let isScanning = false;

    // Connect to WebSocket for NFC scanning
    function connectWebSocket() {
        ws = new WebSocket('ws://localhost:3001');
        
        ws.onopen = () => {
            console.log('Connected to NFC scanner');
        };
        
        ws.onmessage = (event) => {
            try {
                const message = JSON.parse(event.data);
                
                if (message.type === 'tag_scanned' && isScanning) {
                    handleTagScan(message.data.tag_uid);
                }
            } catch (error) {
                console.error('WebSocket message error:', error);
            }
        };
        
        ws.onerror = (error) => {
            console.error('WebSocket error:', error);
        };
        
        ws.onclose = () => {
            console.log('WebSocket disconnected');
            setTimeout(connectWebSocket, 5000);
        };
    }

    // Handle NFC tag scan
    function handleTagScan(tagUid) {
        console.log('Tag scanned:', tagUid);
        
        // Update button text
        const scanButton = document.getElementById('scan-tag-search-btn');
        const originalContent = scanButton.innerHTML;
        scanButton.innerHTML = `
            <svg class="size-5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Tag detected...
        `;
        
        try {
            // Fill search input with scanned tag UID
            const searchInput = document.querySelector('input[name="search"]');
            searchInput.value = tagUid;
            
            // Submit form to search
            searchInput.closest('form').submit();
        } catch (error) {
            console.error('Error processing tag:', error);
            resetScanButton();
            alert('Error searching for this NFC tag');
        }
    }

    // Reset scan button state
    function resetScanButton() {
        isScanning = false;
        const scanButton = document.getElementById('scan-tag-search-btn');
        scanButton.innerHTML = `
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
            </svg>
            Scan
        `;
        scanButton.classList.remove('opacity-75', 'cursor-wait');
    }

    // Scan button click handler
    document.getElementById('scan-tag-search-btn').addEventListener('click', function() {
        if (isScanning) {
            // Stop scanning
            resetScanButton();
        } else {
            // Start scanning
            isScanning = true;
            this.classList.add('opacity-75', 'cursor-wait');
            this.innerHTML = `
                <svg class="size-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Waiting for tag...
            `;
            
            // Auto-stop after 30 seconds
            setTimeout(() => {
                if (isScanning) {
                    resetScanButton();
                    alert('NFC scan timeout. Please try again.');
                }
            }, 30000);
        }
    });

    // Connect on page load
    connectWebSocket();
</script>
@endpush

@endsection
