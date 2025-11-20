@extends('layouts.admin')

@section('title', 'Scan New NFC Tag')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Scan New NFC Tag</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Scan a physical NFC tag to add it to the system
            </p>
        </div>
        <x-button variant="secondary" :href="route('admin.nfc-tags.index')">
            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to NFC Tags
        </x-button>
    </div>

    <!-- Instructions -->
    <div class="rounded-lg border-2 border-blue-500 bg-blue-50 p-6 dark:bg-blue-900/20">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-200 mb-2">How to Add a New Tag</h3>
                <ol class="space-y-2 text-sm text-blue-800 dark:text-blue-300 list-decimal list-inside">
                    <li>Click the <strong>"Scan Physical Tag"</strong> button below</li>
                    <li>Place your physical NFC tag on the USB reader</li>
                    <li>The tag's UID will be automatically detected and filled in</li>
                    <li>Optionally assign the tag to a patient</li>
                    <li>Click "Save NFC Tag" to add it to the system</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- NFC Reader Status -->
    <div id="nfc-reader-status" class="hidden rounded-lg border-2 border-blue-500 bg-blue-50 p-6 dark:bg-blue-900/20">
        <div class="mb-4">
            <div class="flex items-center gap-3 mb-2">
                <div id="reader-indicator" class="size-3 rounded-full bg-gray-400"></div>
                <div>
                    <h3 class="text-sm font-medium text-blue-900 dark:text-blue-200">NFC Reader Status</h3>
                    <p id="reader-status-text" class="text-sm text-blue-700 dark:text-blue-300">Connecting...</p>
                </div>
            </div>
            <p class="text-xs text-blue-600 dark:text-blue-300 ml-6">
                Make sure your USB NFC reader is connected and the NFC server is running.
            </p>
        </div>
        
        <button
            id="scan-tag-btn"
            type="button"
            class="w-full rounded-lg bg-blue-600 px-6 py-3 text-white font-medium transition hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed"
        >
            <span class="flex items-center justify-center gap-2">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                Scan Physical Tag
            </span>
        </button>
        
        <p class="text-xs text-gray-600 dark:text-gray-400 mt-3 text-center">
            Click button, then place the NFC tag on your reader
        </p>
    </div>

    <!-- Form -->
    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
        <form method="POST" action="{{ route('admin.nfc-tags.store') }}" class="space-y-6">
            @csrf
            
            <div class="space-y-6">
                <!-- Tag UID -->
                <div>
                    <label for="tag_uid_display" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Tag UID <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="tag_uid_display"
                        readonly
                        placeholder="Scan a tag to auto-fill this field"
                        value="{{ old('tag_uid', $nfcTag->tag_uid ?? '') }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white @error('tag_uid') border-red-500 @enderror"
                    />
                    <!-- Hidden field that actually submits -->
                    <input type="hidden" name="tag_uid" id="tag_uid" value="{{ old('tag_uid', $nfcTag->tag_uid ?? '') }}" required>
                    
                    @error('tag_uid')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                    
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        This field will be automatically filled when you scan a physical tag
                    </p>
                </div>

                <!-- Patient Assignment -->
                <div>
                    <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Assign to Patient (Optional)
                    </label>
                    <div class="mt-1">
                        <input
                            type="text"
                            id="patient_search"
                            placeholder="Search patients by name, email, or contact..."
                            class="mb-2 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                        <select
                            name="patient_id"
                            id="patient_id"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            size="8"
                        >
                            <option value="">Unassigned</option>
                            @foreach(\App\Models\Patient::whereDoesntHave('nfcTag')->orderBy('first_name')->orderBy('last_name')->get() as $patient)
                                <option 
                                    value="{{ $patient->id }}"
                                    {{ request('patient_id') == $patient->id ? 'selected' : '' }}
                                    data-search="{{ strtolower($patient->first_name . ' ' . $patient->last_name . ' ' . $patient->email . ' ' . ($patient->contact_number ?? '')) }}"
                                >
                                    {{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->date_of_birth->format('M d, Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Search and select a patient to assign this tag to them
                    </p>
                </div>

                <!-- Active Status -->
                <div>
                    <label class="flex items-center gap-2">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1" 
                            checked
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700"
                        />
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Active</span>
                    </label>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Inactive tags cannot be scanned or used
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <x-button variant="secondary" :href="route('admin.nfc-tags.index')">
                    Cancel
                </x-button>
                <x-button type="submit" id="submit-btn" disabled>
                    Save NFC Tag
                </x-button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const readerStatusDiv = document.getElementById('nfc-reader-status');
    const readerIndicator = document.getElementById('reader-indicator');
    const readerStatusText = document.getElementById('reader-status-text');
    const scanBtn = document.getElementById('scan-tag-btn');
    const tagUidInput = document.getElementById('tag_uid'); // Hidden field
    const tagUidDisplay = document.getElementById('tag_uid_display'); // Visible readonly field
    const submitBtn = document.getElementById('submit-btn');
    const patientSearch = document.getElementById('patient_search');
    const patientSelect = document.getElementById('patient_id');
    
    let isScanning = false;
    let scanTimeout = null;
    let ws = null;

    // Show status div
    readerStatusDiv.classList.remove('hidden');
    
    // Connect to WebSocket server
    function connectWebSocket() {
        ws = new WebSocket('ws://localhost:3001');
        
        ws.onopen = () => {
            console.log('Connected to NFC scanner WebSocket');
            readerIndicator.classList.remove('bg-gray-400', 'bg-red-500');
            readerIndicator.classList.add('bg-green-500', 'animate-pulse');
            readerStatusText.textContent = 'Scanner ready - place tag on reader to scan';
        };
        
        ws.onmessage = (event) => {
            try {
                const message = JSON.parse(event.data);
                console.log('WebSocket message received:', message);
                
                if (message.type === 'tag_scanned') {
                    console.log('Tag scanned! Data:', message.data);
                    
                    // Just process the scan - don't mess with button state
                    // The button is controlled by user clicks only
                    handleScannedTag(message.data);
                } else if (message.type === 'scanner_status') {
                    console.log('Scanner status:', message.connected);
                    if (message.connected) {
                        readerIndicator.classList.remove('bg-gray-400', 'bg-red-500');
                        readerIndicator.classList.add('bg-green-500', 'animate-pulse');
                        readerStatusText.textContent = '✓ Scanner ready - click button to scan';
                    } else {
                        readerIndicator.classList.remove('bg-green-500', 'animate-pulse');
                        readerIndicator.classList.add('bg-red-500');
                        readerStatusText.textContent = '⚠️  NFC scanner not connected - start scanner first';
                    }
                }
            } catch (error) {
                console.error('WebSocket message error:', error);
            }
        };
        
        ws.onerror = (error) => {
            console.error('WebSocket error:', error);
            readerIndicator.classList.remove('bg-green-500', 'animate-pulse');
            readerIndicator.classList.add('bg-gray-400');
            readerStatusText.textContent = '⚠️  Scanner server not running - scans will not work';
        };
        
        ws.onclose = () => {
            console.log('WebSocket disconnected, reconnecting...');
            readerIndicator.classList.remove('bg-green-500', 'animate-pulse');
            readerIndicator.classList.add('bg-gray-400');
            readerStatusText.textContent = 'Reconnecting to scanner...';
            ws = null;
            setTimeout(connectWebSocket, 5000);
        };
    }

    // Connect on page load
    connectWebSocket();

    // Patient search functionality
    const options = Array.from(patientSelect.options);
    patientSearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        
        options.forEach(option => {
            if (option.value === '') {
                option.style.display = '';
                return;
            }
            
            const searchData = option.getAttribute('data-search') || '';
            option.style.display = searchData.includes(searchTerm) ? '' : 'none';
        });
    });

    // Handle scan button click
    scanBtn.addEventListener('click', () => {
        if (isScanning) return;
        
        if (!ws || ws.readyState !== WebSocket.OPEN) {
            readerStatusText.textContent = '⚠️  Scanner server not connected - scans will not work';
            return;
        }
        
        startScanning();
    });
    
    function startScanning() {
        isScanning = true;
        scanBtn.disabled = true;
        scanBtn.innerHTML = `
            <span class="flex items-center justify-center gap-2">
                <svg class="size-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Waiting for tag... Tap NFC tag on reader now
            </span>
        `;
        readerStatusText.textContent = '📱 Ready! Tap your NFC tag on the reader now...';
        
        // Auto-cancel after 30 seconds
        scanTimeout = setTimeout(() => {
            if (isScanning) {
                stopScanning();
                resetScanButton();
                readerStatusText.textContent = 'Scan timeout - click button to try again';
            }
        }, 30000);
    }

    function handleScannedTag(scanData) {
        console.log('handleScannedTag called with:', scanData);
        const uid = scanData.tag_uid;
        
        // Update both hidden and visible fields
        tagUidInput.value = uid;
        tagUidDisplay.value = uid;
        
        // Style the visible field
        tagUidDisplay.classList.add('bg-green-50', 'border-green-500', 'dark:bg-green-900/20');
        tagUidDisplay.classList.remove('border-gray-300');
        
        // Enable submit button
        console.log('Submit button before enabling:', submitBtn, 'disabled:', submitBtn?.disabled);
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.removeAttribute('disabled');
            // Remove the disabled styling classes
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            console.log('Submit button after enabling:', 'disabled:', submitBtn.disabled);
        } else {
            console.error('Submit button not found!');
        }
        
        // Only reset scan button if we were in scanning mode
        if (isScanning) {
            stopScanning();
            console.log('About to reset scan button, current disabled state:', scanBtn.disabled);
            resetScanButton();
            console.log('After reset, disabled state:', scanBtn.disabled);
        }
        
        readerStatusText.textContent = `✓ Tag scanned successfully: ${uid}`;
        
        // Show success message
        const existingMsg = document.getElementById('success-message');
        if (existingMsg) existingMsg.remove();
        
        const successMsg = document.createElement('p');
        successMsg.id = 'success-message';
        successMsg.className = 'text-sm text-green-600 dark:text-green-400 mt-2 font-semibold';
        successMsg.innerHTML = `✓ Tag scanned successfully!<br><span class="text-xs text-gray-600 dark:text-gray-400">UID: ${uid} | Type: ${scanData.card_type}</span>`;
        tagUidDisplay.parentElement.appendChild(successMsg);
        
        setTimeout(() => successMsg.remove(), 8000);
    }

    function stopScanning() {
        isScanning = false;
        if (scanTimeout) {
            clearTimeout(scanTimeout);
            scanTimeout = null;
        }
    }

    function resetScanButton() {
        scanBtn.disabled = false;
        scanBtn.innerHTML = `
            <span class="flex items-center justify-center gap-2">
                <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                Scan Physical Tag
            </span>
        `;
    }
</script>
@endpush
@endsection
