@extends('layouts.kiosk')

@section('title', 'Check-In Kiosk')

@section('header', 'LifeTag Check-In')

@section('content')

<!-- IDLE STATE: Waiting for scan -->
<div id="idle-state">
    @include('admin.kiosk._idle_state')
</div>

<!-- SUCCESS STATE: Show patient info -->
<div id="success-state" class="hidden">
    @include('admin.kiosk._success_state')
</div>

<!-- WALK-IN FORM STATE -->
<div id="walkin-state" class="hidden">
    @include('admin.kiosk._walkin_form')
</div>

<!-- PATIENT LOOKUP STATE -->
<div id="lookup-state" class="hidden">
    @include('admin.kiosk._patient_lookup')
</div>

<!-- ERROR MODAL -->
<div id="error-modal" class="fixed inset-0 bg-gray-900/50 dark:bg-gray-900/80 hidden z-50 flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4 p-8 text-center">
        <div class="mb-4">
            <svg class="w-16 h-16 mx-auto text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Error</h3>
        <p id="error-message" class="text-gray-600 dark:text-gray-400 mb-6"></p>
        <button onclick="closeErrorModal()" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors">
            OK
        </button>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let ws = null;
    let resetTimeout = null;
    const RESET_DELAY = 5000; // 5 seconds

    // Update time
    function updateTime() {
        const now = new Date();
        const timeStr = now.toLocaleString('en-US', { 
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: 'numeric', 
            minute: '2-digit',
            hour12: true 
        });
        document.getElementById('current-time').textContent = timeStr;
    }
    setInterval(updateTime, 1000);

    // Connect to WebSocket
    function connectWebSocket() {
        try {
            ws = new WebSocket('ws://localhost:3001');
            
            ws.onopen = () => {
                console.log('Connected to NFC scanner');
                updateScannerStatus(true);
            };
            
            ws.onmessage = (event) => {
                try {
                    const message = JSON.parse(event.data);
                    
                    if (message.type === 'tag_scanned') {
                        handleTagScan(message.data.tag_uid);
                    }
                } catch (error) {
                    console.error('WebSocket message error:', error);
                }
            };
            
            ws.onerror = (error) => {
                console.warn('NFC Scanner not available - use manual options');
                updateScannerStatus(false);
            };
            
            ws.onclose = () => {
                console.log('NFC Scanner disconnected');
                updateScannerStatus(false);
                // Try to reconnect after 10 seconds
                setTimeout(connectWebSocket, 10000);
            };
        } catch (error) {
            console.warn('Could not connect to NFC scanner:', error);
            updateScannerStatus(false);
        }
    }

    // Update scanner status indicator
    function updateScannerStatus(isConnected) {
        const statusEl = document.querySelector('.scanner-status');
        if (statusEl) {
            if (isConnected) {
                statusEl.innerHTML = `
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    <span class="text-sm font-medium text-green-700 dark:text-green-300">Scanner Ready</span>
                `;
            } else {
                statusEl.innerHTML = `
                    <span class="relative flex h-3 w-3 bg-gray-400 rounded-full"></span>
                    <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Scanner Offline - Use Manual Options</span>
                `;
            }
        }
    }

    // Handle NFC tag scan
    async function handleTagScan(tagUid) {
        try {
            console.log('Scanning tag:', tagUid);
            const response = await fetch('/admin/kiosk/check-in', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ tag_uid: tagUid })
            });

            console.log('Response status:', response.status);
            const data = await response.json();
            console.log('Response data:', data);

            if (data.success) {
                showSuccess(data);
            } else {
                showError(data.message || 'Tag not recognized. Please see reception.');
            }
        } catch (error) {
            console.error('Check-in error:', error);
            showError('Error: ' + error.message);
        }
    }

    // Show success state
    function showSuccess(data) {
        // Hide other states
        document.getElementById('idle-state').classList.add('hidden');
        document.getElementById('walkin-state').classList.add('hidden');
        
        // Show success state
        const successState = document.getElementById('success-state');
        successState.classList.remove('hidden');

        // Populate patient info
        const initials = data.patient.first_name[0] + (data.patient.last_name?.[0] || '');
        document.getElementById('patient-avatar').textContent = initials;
        document.getElementById('patient-name').textContent = `${data.patient.first_name} ${data.patient.last_name || ''}`;
        document.getElementById('patient-id').textContent = `#${data.patient.id}`;
        document.getElementById('checkin-time').textContent = new Date().toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit', hour12: true });
        document.getElementById('visit-type').textContent = data.visit.visit_type === 'scheduled' ? 'Scheduled' : 'Walk-in';

        // Show appointment info if exists
        if (data.appointment) {
            document.getElementById('appointment-info').classList.remove('hidden');
            const apptTime = new Date(data.appointment.appointment_date).toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            document.getElementById('appointment-details').textContent = `${data.appointment.reason || 'Check-up'} • ${apptTime}`;
        } else {
            document.getElementById('appointment-info').classList.add('hidden');
        }

        // Set success message
        const greeting = getGreeting();
        document.getElementById('success-message').textContent = `${greeting} ${data.patient.first_name}!`;

        // Start countdown
        startCountdown();
    }

    // Show error modal
    function showError(message) {
        document.getElementById('error-message').textContent = message;
        document.getElementById('error-modal').classList.remove('hidden');
    }
    
    // Close error modal
    function closeErrorModal() {
        document.getElementById('error-modal').classList.add('hidden');
        resetToIdle();
    }

    // Countdown and auto-reset
    function startCountdown() {
        let seconds = 5;
        const countdownEl = document.getElementById('countdown');
        
        const interval = setInterval(() => {
            seconds--;
            countdownEl.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(interval);
                resetToIdle();
            }
        }, 1000);
    }

    // Reset to idle state
    function resetToIdle() {
        document.getElementById('success-state').classList.add('hidden');
        document.getElementById('walkin-state').classList.add('hidden');
        document.getElementById('lookup-state').classList.add('hidden');
        document.getElementById('idle-state').classList.remove('hidden');
    }

    // Get time-based greeting
    function getGreeting() {
        const hour = new Date().getHours();
        if (hour < 12) return 'Good morning,';
        if (hour < 18) return 'Good afternoon,';
        return 'Good evening,';
    }

    // Show walk-in form
    function showWalkInForm() {
        document.getElementById('idle-state').classList.add('hidden');
        document.getElementById('walkin-state').classList.remove('hidden');
        document.getElementById('walkin-name').focus();
    }

    // Show patient lookup
    function showPatientLookup() {
        document.getElementById('idle-state').classList.add('hidden');
        document.getElementById('lookup-state').classList.remove('hidden');
        
        // Initialize search input when showing the lookup state
        setTimeout(() => {
            initializeSearchInput();
            const searchInput = document.getElementById('patient-search-input');
            if (searchInput) {
                searchInput.focus();
            }
        }, 100);
        
        loadTestTags();
    }

    // Simulate NFC scan for testing (remove in production)
    function simulateScan(tagUid) {
        if (!tagUid) {
            tagUid = prompt('Enter NFC Tag UID to simulate:');
        }
        if (tagUid) {
            handleTagScan(tagUid);
        }
    }
    // Add keyboard shortcut for testing: Ctrl+Shift+S
    document.addEventListener('keydown', (e) => {
        if (e.ctrlKey && e.shiftKey && e.key === 'S') {
            simulateScan();
        }
    });

    // Walk-in form submit
    const walkinForm = document.getElementById('walkin-form');
    if (walkinForm) {
        walkinForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = {
                first_name: document.getElementById('walkin-first-name').value,
                last_name: document.getElementById('walkin-last-name').value,
                date_of_birth: document.getElementById('walkin-dob').value,
                gender: document.getElementById('walkin-gender').value,
                contact_number: document.getElementById('walkin-contact').value || null,
                email: document.getElementById('walkin-email').value || null,
                address: document.getElementById('walkin-address').value || null,
                blood_type: document.getElementById('walkin-blood-type').value || null,
                allergies: document.getElementById('walkin-allergies').value || null,
                medical_conditions: document.getElementById('walkin-medical-conditions').value || null,
                emergency_contact_name: document.getElementById('walkin-emergency-name').value || null,
                emergency_contact_number: document.getElementById('walkin-emergency-contact').value || null,
                notes: document.getElementById('walkin-notes').value || null
            };

            try {
                const response = await fetch('/admin/kiosk/walk-in', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (data.success) {
                    walkinForm.reset();
                    showSuccess(data);
                } else {
                    showError(data.message || 'Check-in failed. Please try again.');
                }
            } catch (error) {
                console.error('Walk-in error:', error);
                showError('Connection error. Please try again.');
            }
        });
    }

    // Load test tags for easy testing
    async function loadTestTags() {
        @if(config('app.debug'))
        try {
            const response = await fetch('/api/nfc-tags?limit=10');
            const data = await response.json();
            
            const testTagsList = document.getElementById('test-tags-list');
            if (data.data && data.data.length > 0) {
                testTagsList.innerHTML = data.data.map(tag => `
                    <button 
                        onclick="simulateScan('${tag.tag_uid}')" 
                        class="w-full text-left px-3 py-2 bg-yellow-100 hover:bg-yellow-200 dark:bg-yellow-900/40 dark:hover:bg-yellow-900/60 rounded text-sm text-yellow-900 dark:text-yellow-200 transition"
                    >
                        <span class="font-mono font-bold">${tag.tag_uid}</span> - ${tag.patient?.first_name || 'Unknown'} ${tag.patient?.last_name || ''}
                    </button>
                `).join('');
            } else {
                testTagsList.innerHTML = '<p class="text-xs text-yellow-700 dark:text-yellow-400">No tags available</p>';
            }
        } catch (error) {
            console.error('Failed to load test tags:', error);
        }
        @endif
    }

    // Patient search functionality
    let searchTimeout = null;
    
    function initializeSearchInput() {
        const searchInput = document.getElementById('patient-search-input');
        if (!searchInput) {
            console.log('Search input not found yet');
            return;
        }
        
        if (searchInput.dataset.initialized) {
            console.log('Search input already initialized');
            return;
        }
        
        searchInput.dataset.initialized = 'true';
        searchInput.addEventListener('input', (e) => {
            if (searchTimeout) {
                clearTimeout(searchTimeout);
            }
            const query = e.target.value.trim();
            
            const resultsDiv = document.getElementById('patient-search-results');
            if (query.length < 2) {
                if (resultsDiv) {
                    resultsDiv.innerHTML = '';
                }
                return;
            }
            
            searchTimeout = setTimeout(() => searchPatients(query), 300);
        });
        console.log('Search input initialized');
    }
    
    // Don't initialize on page load, only when modal opens
    // initializeSearchInput();

    // Search patients
    async function searchPatients(query) {
        console.log('Searching for:', query);
        
        const resultsDiv = document.getElementById('patient-search-results');
        if (!resultsDiv) {
            console.error('Results div not found!');
            return;
        }
        
        resultsDiv.innerHTML = '<p class="text-center text-gray-500 dark:text-gray-400 py-4">Searching...</p>';
        
        try {
            const url = `/api/kiosk/patients/search?q=${encodeURIComponent(query)}`;
            console.log('Fetching:', url);
            
            const response = await fetch(url);
            console.log('Response status:', response.status);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const data = await response.json();
            console.log('Search results:', data);
            console.log('Data array length:', data.data ? data.data.length : 0);
            
            if (data.data && Array.isArray(data.data) && data.data.length > 0) {
                console.log('Rendering', data.data.length, 'patients');
                resultsDiv.innerHTML = data.data.map(patient => {
                    const firstName = patient.first_name || '';
                    const lastName = patient.last_name || '';
                    const contact = patient.contact_number || 'No contact';
                    return `
                    <button 
                        onclick="checkInPatient(${patient.id}, '${firstName.replace(/'/g, "\\'")} ${lastName.replace(/'/g, "\\'")}')"
                        class="w-full text-left p-4 bg-gray-50 hover:bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 rounded-lg transition border border-gray-200 dark:border-gray-600"
                    >
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-900 dark:text-white">${firstName} ${lastName}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">${contact}</p>
                            </div>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </button>
                `;
                }).join('');
            } else {
                console.log('No patients found in response');
                resultsDiv.innerHTML = '<p class="text-center text-gray-500 dark:text-gray-400 py-4">No patients found</p>';
            }
        } catch (error) {
            console.error('Search error:', error);
            resultsDiv.innerHTML = '<p class="text-center text-red-500 dark:text-red-400 py-4">Error searching. Please try again.</p>';
        }
    }

    // Check in selected patient
    async function checkInPatient(patientId, patientName) {
        try {
            const response = await fetch('/admin/kiosk/walk-in', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ patient_id: patientId })
            });

            const data = await response.json();

            if (data.success) {
                showSuccess(data);
            } else {
                showError(data.message || 'Check-in failed');
            }
        } catch (error) {
            console.error('Check-in error:', error);
            showError('Connection error. Please try again.');
        }
    }

    // Initialize
    connectWebSocket();
</script>
@endpush
