<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LifeTag Kiosk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-green-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    
    <!-- Full Screen Container -->
    <div class="min-h-screen flex flex-col">
        
        <!-- Header -->
        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm border-b border-gray-200 dark:border-gray-700 px-8 py-6">
            <div class="flex items-center justify-between max-w-7xl mx-auto">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/lifetag_logo_wide.png') }}" alt="LifeTag" class="h-8 w-auto max-w-[140px]">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Patient Check-In Kiosk</h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Scan your NFC tag to check in</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ now()->format('l, F j, Y') }}</p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white" id="current-time">{{ now()->format('g:i A') }}</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-5xl">
                
                <!-- Idle State (default) -->
                <div id="idle-state" class="text-center">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-16 border border-gray-200 dark:border-gray-700">
                        <div class="mb-8">
                            <div class="inline-flex items-center justify-center w-32 h-32 bg-gradient-to-br from-blue-500 to-green-500 rounded-full mb-6 animate-pulse" id="scan-indicator">
                                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">Ready to Scan</h2>
                            <p class="text-xl text-gray-600 dark:text-gray-400">Please tap your NFC tag on the scanner</p>
                            
                            <!-- Scanner Status -->
                            <div class="mt-6 inline-flex items-center gap-2 px-4 py-2 bg-green-100 dark:bg-green-900/30 rounded-full">
                                <span class="relative flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                                </span>
                                <span class="text-sm font-semibold text-green-700 dark:text-green-400">Scanner Active</span>
                            </div>
                        </div>
                        
                        <!-- Recent Scans Ticker -->
                        <div id="recent-scans" class="mb-8 hidden">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Recent Check-Ins</p>
                            <div id="recent-scans-list" class="flex flex-wrap gap-2 justify-center">
                                <!-- Recent scans will appear here -->
                            </div>
                        </div>
                        
                        <!-- Manual Entry Option -->
                        <div class="mt-12 pt-8 border-t border-gray-200 dark:border-gray-700">
                            <button onclick="showManualEntry()" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-xl font-semibold transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                Search Patient Manually
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Loading State -->
                <div id="loading-state" class="hidden text-center">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-16 border border-gray-200 dark:border-gray-700">
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-blue-100 dark:bg-blue-900/30 rounded-full mb-6">
                            <svg class="w-12 h-12 text-blue-600 dark:text-blue-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Processing...</h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400">Please wait</p>
                    </div>
                </div>

                <!-- Patient Info State -->
                <div id="patient-state" class="hidden">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-12 border border-gray-200 dark:border-gray-700">
                        
                        <!-- Patient Header -->
                        <div class="flex items-start gap-6 mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-blue-500 to-green-500 rounded-full flex items-center justify-center">
                                    <span class="text-3xl font-bold text-white" id="patient-initials"></span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2" id="patient-name"></h2>
                                <div class="grid grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400">Date of Birth:</span>
                                        <span class="ml-2 font-semibold text-gray-900 dark:text-white" id="patient-dob"></span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400">Age:</span>
                                        <span class="ml-2 font-semibold text-gray-900 dark:text-white" id="patient-age"></span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400">Gender:</span>
                                        <span class="ml-2 font-semibold text-gray-900 dark:text-white" id="patient-gender"></span>
                                    </div>
                                    <div>
                                        <span class="text-gray-600 dark:text-gray-400">Contact:</span>
                                        <span class="ml-2 font-semibold text-gray-900 dark:text-white" id="patient-contact"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Appointments Today -->
                        <div id="appointments-section" class="mb-8">
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Appointments Today</h3>
                            <div id="appointments-list" class="space-y-3">
                                <!-- Appointments will be inserted here -->
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-4">
                            <button onclick="handleCheckIn()" id="check-in-btn" class="hidden py-6 px-8 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-2xl font-bold text-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Check In
                            </button>
                            
                            <button onclick="handleWalkIn()" id="walk-in-btn" class="py-6 px-8 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-2xl font-bold text-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Log Walk-In
                            </button>

                            <button onclick="resetKiosk()" class="col-span-2 py-4 px-8 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-2xl font-semibold text-lg transition-colors">
                                Cancel
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Success State -->
                <div id="success-state" class="hidden text-center">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-16 border border-gray-200 dark:border-gray-700">
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-green-100 dark:bg-green-900/30 rounded-full mb-6">
                            <svg class="w-12 h-12 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2" id="success-title">Success!</h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8" id="success-message"></p>
                        <p class="text-sm text-gray-500 dark:text-gray-500">Returning to scan screen in <span id="countdown">3</span> seconds...</p>
                    </div>
                </div>

                <!-- Error State -->
                <div id="error-state" class="hidden text-center">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-16 border border-red-200 dark:border-red-900">
                        <div class="inline-flex items-center justify-center w-24 h-24 bg-red-100 dark:bg-red-900/30 rounded-full mb-6">
                            <svg class="w-12 h-12 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-red-600 dark:text-red-400 mb-2">Error</h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400 mb-8" id="error-message"></p>
                        <button onclick="resetKiosk()" class="py-4 px-8 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-xl font-semibold transition-colors">
                            Try Again
                        </button>
                    </div>
                </div>

                <!-- Patient Lookup State -->
                <div id="lookup-state" class="hidden">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 border border-gray-200 dark:border-gray-700 max-w-2xl mx-auto">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Search Patient</h2>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search by name or contact number</label>
                            <div class="relative">
                                <input type="text" id="patient-search-input" 
                                       placeholder="Type patient name or phone number..."
                                       class="w-full px-4 py-3 pl-10 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                       oninput="searchPatients(this.value)">
                                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>

                        <div id="patient-search-results" class="mb-6 max-h-96 overflow-y-auto space-y-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">Start typing to search for patients...</p>
                        </div>

                        <div class="flex gap-4">
                            <button onclick="resetKiosk()" class="flex-1 py-3 px-6 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg font-semibold transition-colors">
                                Cancel
                            </button>
                            <button onclick="showWalkInForm()" class="flex-1 py-3 px-6 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-colors">
                                Create New Walk-In
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Walk-In Form State -->
                <div id="walkin-state" class="hidden">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl p-8 border border-gray-200 dark:border-gray-700 max-w-2xl mx-auto">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Walk-In Check-In</h2>
                        
                        <form id="walkin-form" class="space-y-6" onsubmit="handleWalkInSubmit(event)">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name *</label>
                                <input type="text" id="walkin-name" required 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Number</label>
                                <input type="tel" id="walkin-contact" 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Purpose of Visit</label>
                                <textarea id="walkin-purpose" rows="3" 
                                          class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                            </div>

                            <div class="flex gap-4 pt-4">
                                <button type="button" onclick="resetKiosk()" class="flex-1 py-3 px-6 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg font-semibold transition-colors">
                                    Cancel
                                </button>
                                <button type="submit" class="flex-1 py-3 px-6 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition-colors inline-flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Check In
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm border-t border-gray-200 dark:border-gray-700 px-8 py-4">
            <div class="max-w-7xl mx-auto flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                <p>© {{ date('Y') }} LifeTag Medical Records System</p>
                <p>Logged in as: <span class="font-semibold">{{ auth()->user()->name }}</span></p>
            </div>
        </div>

    </div>

    <script>
        // State management
        let currentPatient = null;
        let selectedAppointment = null;
        let lastScanTime = null;
        
        // Update clock
        setInterval(() => {
            const now = new Date();
            document.getElementById('current-time').textContent = now.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
        }, 1000);

        // Poll for new scans every 2 seconds
        setInterval(() => {
            pollForNewScans();
        }, 2000);

        // Poll for new scans from NFC reader
        async function pollForNewScans() {
            try {
                const response = await fetch('/api/nfc/latest-scan');
                const data = await response.json();
                
                if (data.scan && data.scan.time !== lastScanTime) {
                    lastScanTime = data.scan.time;
                    processScan(data.scan.tag_uid);
                }
            } catch (error) {
                // Silently fail - scanner might not be running
            }
        }

        // Show state
        function showState(state) {
            ['idle', 'loading', 'patient', 'success', 'error', 'lookup', 'walkin'].forEach(s => {
                document.getElementById(`${s}-state`).classList.add('hidden');
            });
            document.getElementById(`${state}-state`).classList.remove('hidden');
        }

        // Show patient lookup
        function showPatientLookup() {
            showState('lookup');
            setTimeout(() => {
                document.getElementById('patient-search-input').focus();
            }, 100);
        }

        // Show walk-in form
        function showWalkInForm() {
            showState('walkin');
            // Clear form
            document.getElementById('walkin-form').reset();
            setTimeout(() => {
                document.getElementById('walkin-name').focus();
            }, 100);
        }

        // Search patients
        let searchTimeout = null;
        async function searchPatients(query) {
            if (query.length < 2) {
                document.getElementById('patient-search-results').innerHTML = 
                    '<p class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">Type at least 2 characters to search...</p>';
                return;
            }

            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(async () => {
                try {
                    const response = await fetch(`/api/patients/search?q=${encodeURIComponent(query)}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    const data = await response.json();
                    
                    const resultsDiv = document.getElementById('patient-search-results');
                    
                    if (data.patients && data.patients.length > 0) {
                        resultsDiv.innerHTML = data.patients.map(patient => `
                            <div class="p-4 border border-gray-200 dark:border-gray-600 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-900/20 cursor-pointer transition"
                                 onclick="selectPatientForCheckIn(${patient.id}, '${patient.name}')">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">${patient.name}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">${patient.age} years • ${patient.date_of_birth}</p>
                                        ${patient.contact_number ? `<p class="text-sm text-gray-500 dark:text-gray-500">${patient.contact_number}</p>` : ''}
                                    </div>
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        `).join('');
                    } else {
                        resultsDiv.innerHTML = '<p class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">No patients found. Try a different search or create a new walk-in.</p>';
                    }
                } catch (error) {
                    console.error('Search error:', error);
                    document.getElementById('patient-search-results').innerHTML = 
                        '<p class="text-sm text-red-600 dark:text-red-400 text-center py-8">Error searching patients. Please try again.</p>';
                }
            }, 300);
        }

        // Select patient for manual check-in
        async function selectPatientForCheckIn(patientId, patientName) {
            showState('loading');
            
            try {
                const response = await fetch('{{ route('admin.nfc-scan.walk-in') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ patient_id: patientId })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess('Checked In Successfully', `${patientName} has been checked in as a walk-in.`);
                } else {
                    showError(data.message);
                }
            } catch (error) {
                showError('Failed to check in patient. Please try again.');
            }
        }

        // Handle walk-in form submission
        async function handleWalkInSubmit(event) {
            event.preventDefault();
            
            const name = document.getElementById('walkin-name').value;
            const contact = document.getElementById('walkin-contact').value;
            const purpose = document.getElementById('walkin-purpose').value;

            showState('loading');

            try {
                const response = await fetch('{{ route('admin.kiosk.walk-in') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        name: name,
                        contact_number: contact,
                        purpose: purpose 
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess('Walk-In Registered', `${name} has been registered and checked in successfully.`);
                } else {
                    showError(data.message);
                }
            } catch (error) {
                showError('Failed to register walk-in. Please try again.');
            }
        }

        // Simulate NFC scan (for testing - replace with actual NFC reader integration)
        function simulateNfcScan(tagUid) {
            processScan(tagUid);
        }

        // Process NFC scan
        async function processScan(tagUid) {
            // Visual feedback - flash the scan indicator
            const indicator = document.getElementById('scan-indicator');
            indicator.classList.add('ring-4', 'ring-green-400');
            setTimeout(() => indicator.classList.remove('ring-4', 'ring-green-400'), 500);
            
            showState('loading');
            
            try {
                const response = await fetch('{{ route('admin.nfc-scan.process') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ tag_uid: tagUid })
                });

                const data = await response.json();

                if (data.success) {
                    currentPatient = data.patient;
                    displayPatient(data.patient, data.appointments);
                    addToRecentScans(data.patient);
                } else {
                    showError(data.message);
                }
            } catch (error) {
                showError('Failed to process scan. Please try again.');
            }
        }

        // Add to recent scans ticker
        function addToRecentScans(patient) {
            const recentScansSection = document.getElementById('recent-scans');
            const recentScansList = document.getElementById('recent-scans-list');
            
            // Show the section
            recentScansSection.classList.remove('hidden');
            
            // Add scan badge
            const badge = document.createElement('span');
            badge.className = 'px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-sm font-semibold animate-bounce';
            badge.textContent = patient.name;
            
            recentScansList.insertBefore(badge, recentScansList.firstChild);
            
            // Remove animation after 1 second
            setTimeout(() => badge.classList.remove('animate-bounce'), 1000);
            
            // Keep only last 5 scans
            while (recentScansList.children.length > 5) {
                recentScansList.removeChild(recentScansList.lastChild);
            }
        }

        // Display patient information
        function displayPatient(patient, appointments) {
            // Set patient details
            document.getElementById('patient-name').textContent = patient.name;
            document.getElementById('patient-dob').textContent = patient.date_of_birth;
            document.getElementById('patient-age').textContent = patient.age + ' years';
            document.getElementById('patient-gender').textContent = patient.gender;
            document.getElementById('patient-contact').textContent = patient.contact_number;
            
            // Set initials
            const names = patient.name.split(' ');
            const initials = names.map(n => n[0]).join('');
            document.getElementById('patient-initials').textContent = initials;

            // Display appointments
            const appointmentsList = document.getElementById('appointments-list');
            if (appointments && appointments.length > 0) {
                appointmentsList.innerHTML = appointments.map(apt => `
                    <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-xl" data-appointment-id="${apt.id}">
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">${apt.time}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">${apt.reason || 'No reason specified'}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold ${getStatusColor(apt.status)}">
                            ${apt.status}
                        </span>
                    </div>
                `).join('');
                
                // Store first appointment for check-in
                selectedAppointment = appointments[0];
                document.getElementById('check-in-btn').classList.remove('hidden');
            } else {
                appointmentsList.innerHTML = `
                    <div class="text-center py-6 text-gray-500 dark:text-gray-400">
                        No appointments scheduled for today
                    </div>
                `;
                selectedAppointment = null;
                document.getElementById('check-in-btn').classList.add('hidden');
            }

            showState('patient');
        }

        // Handle check-in
        async function handleCheckIn() {
            if (!currentPatient || !selectedAppointment) return;

            showState('loading');

            try {
                const response = await fetch('{{ route('admin.nfc-scan.check-in') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        patient_id: currentPatient.id,
                        appointment_id: selectedAppointment.id
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess('Checked In Successfully', `${currentPatient.name} has been checked in for their ${selectedAppointment.time} appointment.`);
                } else {
                    showError(data.message);
                }
            } catch (error) {
                showError('Failed to check in. Please try again.');
            }
        }

        // Handle walk-in
        async function handleWalkIn() {
            if (!currentPatient) return;

            showState('loading');

            try {
                const response = await fetch('{{ route('admin.nfc-scan.walk-in') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        patient_id: currentPatient.id
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccess('Walk-In Logged', `${currentPatient.name} has been logged as a walk-in patient.`);
                } else {
                    showError(data.message);
                }
            } catch (error) {
                showError('Failed to log walk-in. Please try again.');
            }
        }

        // Show success
        function showSuccess(title, message) {
            document.getElementById('success-title').textContent = title;
            document.getElementById('success-message').textContent = message;
            showState('success');
            
            let countdown = 3;
            const countdownEl = document.getElementById('countdown');
            const interval = setInterval(() => {
                countdown--;
                countdownEl.textContent = countdown;
                if (countdown <= 0) {
                    clearInterval(interval);
                    resetKiosk();
                }
            }, 1000);
        }

        // Show error
        function showError(message) {
            document.getElementById('error-message').textContent = message;
            showState('error');
        }

        // Reset kiosk
        function resetKiosk() {
            currentPatient = null;
            selectedAppointment = null;
            showState('idle');
        }

        // Get status color
        function getStatusColor(status) {
            const colors = {
                'pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
                'confirmed': 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
                'completed': 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
                'cancelled': 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400'
            };
            return colors[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-400';
        }

        // Manual entry
        function showManualEntry() {
            window.location.href = '{{ route('admin.nfc-scan.index') }}';
        }
    </script>

</body>
</html>
