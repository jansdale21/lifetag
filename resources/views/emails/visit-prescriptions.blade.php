<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            margin: 0;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .patient-info {
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .patient-info h2 {
            margin-top: 0;
            color: #1f2937;
        }
        .medication {
            border: 2px solid #2563eb;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 8px;
            background: #f0f9ff;
        }
        .medication-name {
            font-size: 18px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
        }
        .medication-details {
            margin: 10px 0;
        }
        .medication-details strong {
            color: #1f2937;
        }
        .instructions {
            background: white;
            padding: 10px;
            border-left: 4px solid #2563eb;
            margin-top: 10px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    @php
        $clinicSettings = \App\Models\ClinicSetting::get();
    @endphp
    
    <div class="header">
        <h1>{{ $clinicSettings->clinic_name }}</h1>
        <p>{{ $clinicSettings->clinic_address }}</p>
        <p>Phone: {{ $clinicSettings->clinic_phone }} | Email: {{ $clinicSettings->clinic_email }}</p>
    </div>

    <div class="patient-info">
        <h2>Prescription for {{ $visit->patient->full_name }}</h2>
        <p><strong>Patient ID:</strong> #{{ str_pad($visit->patient->id, 4, '0', STR_PAD_LEFT) }}</p>
        <p><strong>Age:</strong> {{ $visit->patient->date_of_birth->age }} years old</p>
        <p><strong>Date:</strong> {{ $visit->visit_date->format('F d, Y') }}</p>
        <p><strong>Visit ID:</strong> {{ $visit->id }}</p>
    </div>

    <h2 style="color: #1e40af;">℞ Prescribed Medications</h2>

    @foreach($visit->prescriptions as $index => $prescription)
    <div class="medication">
        <div class="medication-name">
            {{ $index + 1 }}. {{ $prescription->medication_name }}
            @if($prescription->generic_name)
                <span style="font-size: 14px; color: #64748b;">({{ $prescription->generic_name }})</span>
            @endif
        </div>
        
        <div class="medication-details">
            @if($prescription->strength)
                <p><strong>Strength:</strong> {{ $prescription->strength }}</p>
            @endif
            @if($prescription->form)
                <p><strong>Form:</strong> {{ ucfirst($prescription->form) }}</p>
            @endif
            @if($prescription->route)
                <p><strong>Route:</strong> {{ ucfirst($prescription->route) }}</p>
            @endif
            <p><strong>Dosage:</strong> {{ $prescription->dosage }}</p>
            <p><strong>Frequency:</strong> {{ $prescription->frequency }}</p>
            @if($prescription->timing)
                <p><strong>Timing:</strong> {{ ucfirst(str_replace('_', ' ', $prescription->timing)) }}</p>
            @endif
            @if($prescription->duration_days)
                <p><strong>Duration:</strong> {{ $prescription->duration_days }} days</p>
            @endif
            @if($prescription->quantity)
                <p><strong>Quantity:</strong> {{ $prescription->quantity }} {{ $prescription->unit ?? 'unit(s)' }}</p>
            @endif
        </div>

        @if($prescription->instructions)
        <div class="instructions">
            <strong>Instructions:</strong>
            <p>{{ $prescription->instructions }}</p>
        </div>
        @endif
    </div>
    @endforeach

    <div style="margin-top: 30px; padding: 15px; background: #f9fafb; border-radius: 8px;">
        <p><strong>Prescribed By:</strong> Dr. {{ $clinicSettings->doctor_name }}</p>
        <p><strong>License No:</strong> {{ $clinicSettings->doctor_license_number }}</p>
        <p><strong>PTR No:</strong> {{ $clinicSettings->doctor_ptr_number }}</p>
    </div>

    <div class="footer">
        <p><strong>Important:</strong> Please follow the prescribed dosage and consult your doctor if you experience any adverse effects.</p>
        <p>This is a computer-generated prescription. Please present this to the clinic staff or pharmacist.</p>
    </div>
</body>
</html>
