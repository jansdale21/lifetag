@extends('layouts.admin')

@section('title', 'Patient Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Patient Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Manage patient records, search, and link to parent accounts
            </p>
        </div>
        <div class="flex gap-2">
            <x-button variant="secondary" :href="route('admin.patients.trashed')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                Trash
            </x-button>
            <x-button :href="route('admin.patients.create')">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Add New Patient
            </x-button>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="rounded-lg bg-white p-4 shadow dark:bg-gray-800">
        <!-- NFC Scan Button -->
        <div class="mb-4 pb-4 border-b border-gray-200 dark:border-gray-700">
            <button type="button" id="nfc-scan-btn" class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span id="nfc-scan-text">Scan NFC Tag to Filter Patient</span>
                <svg id="nfc-scan-spinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Tap a patient's NFC tag to instantly view their record</p>
        </div>

        <form method="GET" action="{{ route('admin.patients.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <!-- Search -->
                <x-form.input
                    name="search"
                    label="Search"
                    placeholder="Name, phone, email, NFC UID..."
                    :value="request('search')"
                />

                <!-- Gender Filter -->
                <x-form.input
                    name="gender"
                    label="Gender"
                    type="select"
                >
                    <option value="">All Genders</option>
                    <option value="male" {{ request('gender') === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ request('gender') === 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ request('gender') === 'other' ? 'selected' : '' }}>Other</option>
                </x-form.input>

                <!-- Status Filter -->
                <x-form.input
                    name="status"
                    label="Verification Status"
                    type="select"
                >
                    <option value="">All Statuses</option>
                    <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </x-form.input>

                <!-- NFC Filter -->
                <x-form.input
                    name="has_nfc"
                    label="NFC Tag"
                    type="select"
                >
                    <option value="">All Patients</option>
                    <option value="1" {{ request('has_nfc') === '1' ? 'selected' : '' }}>With NFC Tag</option>
                    <option value="0" {{ request('has_nfc') === '0' ? 'selected' : '' }}>Without NFC Tag</option>
                </x-form.input>
            </div>

            <div class="flex flex-wrap gap-2">
                <x-button type="submit">
                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Search
                </x-button>
                <x-button variant="secondary" :href="route('admin.patients.index')">
                    Clear Filters
                </x-button>
            </div>
        </form>
    </div>

    <!-- Patients Table -->
    <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Patient</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Date of Birth</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Gender</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">NFC Tag</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Parents</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                    @forelse($patients as $patient)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center">
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white">
                                            {{ $patient->first_name }} {{ $patient->last_name }}
                                        </div>
                                        @if($patient->created_via_appointment)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">Created via appointment</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ $patient->date_of_birth->format('M d, Y') }}
                                <div class="text-xs text-gray-400">{{ $patient->date_of_birth->age }} years old</div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                {{ ucfirst($patient->gender) }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                <div>{{ $patient->contact_number ?? 'N/A' }}</div>
                                @if($patient->email)
                                    <div class="text-xs text-gray-400">{{ $patient->email }}</div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                @if($patient->nfcTag)
                                    <x-badge variant="success" icon>
                                        <svg class="size-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        Assigned
                                    </x-badge>
                                @else
                                    <x-badge variant="default">
                                        No Tag
                                    </x-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                @if($patient->parents->count() > 0)
                                    <div class="flex flex-col gap-1">
                                        @foreach($patient->parents->take(2) as $parent)
                                            <div class="text-xs">{{ $parent->name }}</div>
                                        @endforeach
                                        @if($patient->parents->count() > 2)
                                            <div class="text-xs text-gray-400">+{{ $patient->parents->count() - 2 }} more</div>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs text-gray-400">No parent linked</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.patients.show', $patient) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                        View
                                    </a>
                                    <a href="{{ route('admin.patients.edit', $patient) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        Edit
                                    </a>
                                    <form id="delete-patient-{{ $patient->id }}" method="POST" action="{{ route('admin.patients.destroy', $patient) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="showConfirmModal('delete-patient-{{ $patient->id }}', 'Delete {{ $patient->first_name }} {{ $patient->last_name }}?', 'This patient will be moved to trash and can be restored later.', 'red')" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                                <svg class="mx-auto size-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <p class="mt-4 text-lg font-semibold">No patients found</p>
                                <p class="mt-2">Get started by creating a new patient record.</p>
                                <a href="{{ route('admin.patients.create') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add New Patient
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($patients->hasPages())
            <div class="border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-800">
                {{ $patients->links() }}
            </div>
        @endif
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
    async function handleTagScan(tagUid) {
        console.log('Tag scanned:', tagUid);
        
        // Update UI
        document.getElementById('nfc-scan-text').textContent = 'Tag detected, finding patient...';
        
        try {
            // Search for patient with this NFC tag
            const searchInput = document.querySelector('input[name="search"]');
            searchInput.value = tagUid;
            
            // Submit form to search
            searchInput.closest('form').submit();
        } catch (error) {
            console.error('Error processing tag:', error);
            resetNfcButton();
            alert('Error finding patient with this NFC tag');
        }
    }

    // Reset NFC button state
    function resetNfcButton() {
        isScanning = false;
        document.getElementById('nfc-scan-text').textContent = 'Scan NFC Tag to Filter Patient';
        document.getElementById('nfc-scan-spinner').classList.add('hidden');
        document.getElementById('nfc-scan-btn').classList.remove('opacity-75', 'cursor-wait');
    }

    // NFC Scan button click
    document.getElementById('nfc-scan-btn').addEventListener('click', function() {
        if (isScanning) {
            // Stop scanning
            resetNfcButton();
        } else {
            // Start scanning
            isScanning = true;
            this.classList.add('opacity-75', 'cursor-wait');
            document.getElementById('nfc-scan-text').textContent = 'Waiting for NFC tag...';
            document.getElementById('nfc-scan-spinner').classList.remove('hidden');
            
            // Auto-stop after 30 seconds
            setTimeout(() => {
                if (isScanning) {
                    resetNfcButton();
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
