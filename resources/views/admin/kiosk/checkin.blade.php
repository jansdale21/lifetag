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
        ws = new WebSocket('ws://localhost:3001');
        
        ws.onopen = () => {
            console.log('Connected to NFC scanner');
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
            console.error('WebSocket error:', error);
        };
        
        ws.onclose = () => {
            console.log('WebSocket disconnected, reconnecting...');
            setTimeout(connectWebSocket, 5000);
        };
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

    // Show error
    function showError(message) {
        alert(message);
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
        document.getElementById('idle-state').classList.remove('hidden');
    }

    // Get time-based greeting
    function getGreeting() {
        const hour = new Date().getHours();
        if (hour < 12) return 'Good morning,';
        if (hour < 18) return 'Good afternoon,';
        return 'Good evening,';
    }

    // Walk-in button handler
    document.getElementById('walk-in-btn').addEventListener('click', () => {
        document.getElementById('idle-state').classList.add('hidden');
        document.getElementById('walkin-state').classList.remove('hidden');
        document.getElementById('walkin-name').focus();
    });

    // Walk-in cancel
    document.getElementById('walkin-cancel').addEventListener('click', () => {
        document.getElementById('walkin-form').reset();
        resetToIdle();
    });

    // Walk-in form submit
    document.getElementById('walkin-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = {
            name: document.getElementById('walkin-name').value,
            contact_number: document.getElementById('walkin-contact').value,
            purpose: document.getElementById('walkin-purpose').value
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
                document.getElementById('walkin-form').reset();
                showSuccess(data);
            } else {
                showError(data.message || 'Check-in failed. Please try again.');
            }
        } catch (error) {
            console.error('Walk-in error:', error);
            showError('Connection error. Please try again.');
        }
    });

    // Initialize
    connectWebSocket();
</script>
@endpush
