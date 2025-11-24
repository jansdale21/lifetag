@extends('layouts.print')

@section('title', 'Prescription - ' . $visit->patient->full_name)

@section('content')
@php
    $clinicSettings = \App\Models\ClinicSetting::get();
@endphp
<div class="prescription-document">
    <!-- Clinic Header -->
    <div class="clinic-header">
        <div class="clinic-logo">
            <h1>{{ $clinicSettings->clinic_name }}</h1>
            <p class="clinic-tagline">Pediatric Medical Clinic</p>
        </div>
        <div class="clinic-info">
            <p><strong>Address:</strong> {{ $clinicSettings->clinic_address }}</p>
            <p><strong>Phone:</strong> {{ $clinicSettings->clinic_phone }}</p>
            <p><strong>Email:</strong> {{ $clinicSettings->clinic_email }}</p>
        </div>
    </div>

    <hr class="divider">

    <!-- Prescription Header -->
    <div class="prescription-header">
        <h2>PRESCRIPTION</h2>
        <div class="prescription-meta">
            <div class="meta-row">
                <span><strong>Date:</strong> {{ $visit->visit_date->format('F d, Y') }}</span>
                <span><strong>Visit #:</strong> {{ str_pad($visit->id, 6, '0', STR_PAD_LEFT) }}</span>
            </div>
        </div>
    </div>

    <!-- Patient Information -->
    <div class="section">
        <h3>Patient Information</h3>
        <div class="patient-info">
            <div class="info-row">
                <div class="info-item">
                    <span class="label">Name:</span>
                    <span class="value">{{ $visit->patient->full_name }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Age:</span>
                    <span class="value">{{ $visit->patient->date_of_birth->age }} years old</span>
                </div>
                <div class="info-item">
                    <span class="label">Gender:</span>
                    <span class="value">{{ ucfirst($visit->patient->gender) }}</span>
                </div>
            </div>
            <div class="info-row">
                <div class="info-item">
                    <span class="label">Date of Birth:</span>
                    <span class="value">{{ $visit->patient->date_of_birth->format('F d, Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="label">Patient ID:</span>
                    <span class="value">#{{ str_pad($visit->patient->id, 4, '0', STR_PAD_LEFT) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Prescription Details -->
    <div class="section prescription-details">
        <h3>℞ Prescribed Medications</h3>
        
        @foreach($visit->prescriptions as $index => $prescription)
        <div class="medication-box" style="margin-bottom: 20px;">
            <div class="medication-header">
                <span class="medication-number">{{ $index + 1 }}.</span>
                <div class="medication-name">
                    <strong>{{ $prescription->medication_name }}</strong>
                    @if($prescription->generic_name)
                        <span class="generic">({{ $prescription->generic_name }})</span>
                    @endif
                </div>
            </div>
            
            @if($prescription->strength || $prescription->form)
                <div class="medication-specs">
                    @if($prescription->strength)
                        <span><strong>Strength:</strong> {{ $prescription->strength }}</span>
                    @endif
                    @if($prescription->form)
                        <span><strong>Form:</strong> {{ ucfirst($prescription->form) }}</span>
                    @endif
                    @if($prescription->route)
                        <span><strong>Route:</strong> {{ ucfirst($prescription->route) }}</span>
                    @endif
                </div>
            @endif

            <div class="dosage-info">
                <div class="dosage-row">
                    <span><strong>Dosage:</strong> {{ $prescription->dosage }}</span>
                    <span><strong>Frequency:</strong> {{ $prescription->frequency }}</span>
                </div>
                <div class="dosage-row">
                    @if($prescription->timing)
                        <span><strong>Timing:</strong> {{ ucfirst(str_replace('_', ' ', $prescription->timing)) }}</span>
                    @endif
                    @if($prescription->duration_days)
                        <span><strong>Duration:</strong> {{ $prescription->duration_days }} days</span>
                    @endif
                </div>
                @if($prescription->quantity)
                    <div class="dosage-row">
                        <span><strong>Quantity:</strong> {{ $prescription->quantity }} {{ $prescription->unit ?? 'unit(s)' }}</span>
                    </div>
                @endif
            </div>

            @if($prescription->instructions)
                <div class="instructions">
                    <h4>Instructions:</h4>
                    <p>{{ $prescription->instructions }}</p>
                </div>
            @endif

            @if($prescription->indication)
                <div class="indication">
                    <strong>Indication:</strong> {{ $prescription->indication }}
                </div>
            @endif

            @if($prescription->warnings)
                <div class="warnings">
                    <h4>⚠️ Warnings:</h4>
                    <p>{{ $prescription->warnings }}</p>
                </div>
            @endif
        </div>
        @endforeach
    </div>

    <!-- Doctor Information -->
    <div class="section doctor-info">
        <h3>Prescribed By</h3>
        <div class="doctor-details">
            <p><strong>Dr. {{ $clinicSettings->doctor_name }}</strong></p>
            <p>Licensed Physician</p>
            <p>License No: {{ $clinicSettings->doctor_license_number }}</p>
            <p>PTR No: {{ $clinicSettings->doctor_ptr_number }}</p>
            @if($clinicSettings->doctor_s2_license)
            <p>S2 License No: {{ $clinicSettings->doctor_s2_license }}</p>
            @endif
            <div class="signature-container">
                @if($clinicSettings->doctor_signature_path)
                    <div class="signature-with-image">
                        <img src="{{ asset($clinicSettings->doctor_signature_path) }}" alt="Doctor Signature" class="doctor-signature">
                        <p class="signature-line">
                            _________________________________<br>
                            <small>Doctor's Signature</small>
                        </p>
                    </div>
                @else
                    <p class="signature-line">
                        _________________________________<br>
                        <small>Doctor's Signature</small>
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer Notes -->
    <div class="footer-notes">
        <p><strong>Important:</strong> Please follow the prescribed dosage and consult your doctor if you experience any adverse effects.</p>
        <p><strong>Visit ID:</strong> {{ $visit->id }} | <strong>Date:</strong> {{ $visit->visit_date->format('F d, Y') }}</p>
    </div>

    <!-- Print Footer -->
    <div class="print-footer">
        <p>This is a computer-generated prescription. Please present this to the clinic staff or pharmacist.</p>
        <p class="print-date">Printed on: {{ now()->format('F d, Y g:i A') }}</p>
    </div>
</div>

@push('styles')
<style>
    /* Print styles */
    @media print {
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            background: white;
        }

        .prescription-document {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .clinic-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .clinic-logo h1 {
            font-size: 24pt;
            font-weight: bold;
            margin: 0;
            color: #2563eb;
        }

        .clinic-tagline {
            font-size: 10pt;
            color: #666;
            margin: 0;
        }

        .clinic-info {
            text-align: right;
            font-size: 10pt;
        }

        .clinic-info p {
            margin: 2px 0;
        }

        .divider {
            border: none;
            border-top: 2px solid #2563eb;
            margin: 20px 0;
        }

        .prescription-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .prescription-header h2 {
            font-size: 20pt;
            font-weight: bold;
            margin: 0 0 10px 0;
            color: #1e40af;
        }

        .prescription-meta {
            font-size: 10pt;
        }

        .signature-with-image {
            position: relative;
            display: inline-block;
        }

        .signature-with-image .doctor-signature {
            position: relative;
            max-height: 80px;
            max-width: 250px;
            height: auto;
            width: auto;
            display: block;
            margin: 0 auto;
            z-index: 1;
        }

        .signature-with-image .signature-line {
            margin-top: -25px;
            text-align: center;
            position: relative;
            z-index: 0;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .section {
            margin-bottom: 20px;
        }

        .section h3 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #e5e7eb;
            color: #1f2937;
        }

        .patient-info .info-row {
            display: flex;
            gap: 20px;
            margin-bottom: 8px;
        }

        .info-item {
            flex: 1;
        }

        .info-item .label {
            font-weight: bold;
            margin-right: 5px;
        }

        .prescription-details {
            margin-top: 30px;
        }

        .medication-box {
            border: 2px solid #2563eb;
            padding: 15px;
            border-radius: 8px;
            background: #f0f9ff;
            page-break-inside: avoid;
        }

        .medication-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .medication-number {
            font-size: 16pt;
            font-weight: bold;
            color: #1e40af;
            min-width: 30px;
        }

        .medication-name {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1e40af;
            flex: 1;
        }

        .medication-name .generic {
            font-size: 12pt;
            font-weight: normal;
            color: #64748b;
        }

        .medication-specs {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
            margin-left: 40px;
            font-size: 10pt;
        }

        .dosage-info {
            margin-top: 15px;
            margin-left: 40px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
        }

        .dosage-row {
            display: flex;
            gap: 30px;
            margin-bottom: 8px;
        }

        .instructions {
            margin-top: 15px;
            margin-left: 40px;
            padding: 10px;
            background: white;
            border-left: 4px solid #2563eb;
        }

        .instructions h4 {
            margin: 0 0 5px 0;
            font-size: 11pt;
            font-weight: bold;
        }

        .instructions p {
            margin: 0;
        }

        .indication {
            margin-top: 10px;
            margin-left: 40px;
            font-size: 10pt;
        }

        .warnings {
            margin-top: 15px;
            margin-left: 40px;
            padding: 10px;
            background: #fef2f2;
            border-left: 4px solid #dc2626;
        }

        .warnings h4 {
            margin: 0 0 5px 0;
            font-size: 11pt;
            font-weight: bold;
            color: #dc2626;
        }

        .warnings p {
            margin: 0;
            font-size: 10pt;
        }

        .doctor-info {
            margin-top: 30px;
        }

        .doctor-details {
            font-size: 11pt;
        }

        .doctor-details p {
            margin: 5px 0;
        }

        .signature-container {
            margin-top: 30px;
            text-align: center;
        }

        .doctor-signature {
            max-height: 80px;
            max-width: 250px;
            height: auto;
            width: auto;
        }

        .signature-line {
            margin-top: 40px;
            text-align: center;
        }

        .signature-line small {
            font-size: 9pt;
            color: #666;
        }

        .footer-notes {
            margin-top: 30px;
            padding: 15px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            font-size: 10pt;
        }

        .footer-notes p {
            margin: 5px 0;
        }

        .print-footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 9pt;
            color: #64748b;
        }

        .print-footer p {
            margin: 3px 0;
        }

        @page {
            margin: 0.5in;
        }
    }

    /* Screen styles */
    @media screen {
        body {
            background: #f3f4f6;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .prescription-document {
            max-width: 800px;
            margin: 20px auto;
            padding: 40px;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .clinic-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .clinic-logo h1 {
            font-size: 24pt;
            font-weight: bold;
            margin: 0;
            color: #2563eb;
        }

        .clinic-tagline {
            font-size: 10pt;
            color: #666;
            margin: 0;
        }

        .clinic-info {
            text-align: right;
            font-size: 10pt;
        }

        .clinic-info p {
            margin: 2px 0;
        }

        .divider {
            border: none;
            border-top: 2px solid #2563eb;
            margin: 20px 0;
        }

        .prescription-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .prescription-header h2 {
            font-size: 20pt;
            font-weight: bold;
            margin: 0 0 10px 0;
            color: #1e40af;
        }

        .prescription-meta {
            font-size: 10pt;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .section {
            margin-bottom: 20px;
        }

        .section h3 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 1px solid #e5e7eb;
            color: #1f2937;
        }

        .patient-info .info-row {
            display: flex;
            gap: 20px;
            margin-bottom: 8px;
        }

        .info-item {
            flex: 1;
        }

        .info-item .label {
            font-weight: bold;
            margin-right: 5px;
        }

        .prescription-details {
            margin-top: 30px;
        }

        .medication-box {
            border: 2px solid #2563eb;
            padding: 15px;
            border-radius: 8px;
            background: #f0f9ff;
        }

        .medication-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .medication-number {
            font-size: 16pt;
            font-weight: bold;
            color: #1e40af;
            min-width: 30px;
        }

        .medication-name {
            font-size: 16pt;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1e40af;
            flex: 1;
        }

        .medication-name .generic {
            font-size: 12pt;
            font-weight: normal;
            color: #64748b;
        }

        .medication-specs {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
            margin-left: 40px;
            font-size: 10pt;
        }

        .dosage-info {
            margin-top: 15px;
            margin-left: 40px;
            padding-top: 15px;
            border-top: 1px dashed #cbd5e1;
        }

        .dosage-row {
            display: flex;
            gap: 30px;
            margin-bottom: 8px;
        }

        .instructions {
            margin-top: 15px;
            margin-left: 40px;
            padding: 10px;
            background: white;
            border-left: 4px solid #2563eb;
        }

        .instructions h4 {
            margin: 0 0 5px 0;
            font-size: 11pt;
            font-weight: bold;
        }

        .instructions p {
            margin: 0;
        }

        .indication {
            margin-top: 10px;
            margin-left: 40px;
            font-size: 10pt;
        }

        .warnings {
            margin-top: 15px;
            margin-left: 40px;
            padding: 10px;
            background: #fef2f2;
            border-left: 4px solid #dc2626;
        }

        .warnings h4 {
            margin: 0 0 5px 0;
            font-size: 11pt;
            font-weight: bold;
            color: #dc2626;
        }

        .warnings p {
            margin: 0;
            font-size: 10pt;
        }

        .doctor-info {
            margin-top: 30px;
        }

        .doctor-details {
            font-size: 11pt;
        }

        .doctor-details p {
            margin: 5px 0;
        }

        .signature-container {
            margin-top: 30px;
            text-align: center;
        }

        .doctor-signature {
            max-height: 80px;
            max-width: 250px;
            height: auto;
            width: auto;
        }

        .signature-line {
            margin-top: 40px;
            text-align: center;
        }

        .signature-line small {
            font-size: 9pt;
            color: #666;
        }

        .footer-notes {
            margin-top: 30px;
            padding: 15px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            font-size: 10pt;
        }

        .footer-notes p {
            margin: 5px 0;
        }

        .signature-with-image {
            position: relative;
            display: inline-block;
        }

        .signature-with-image .doctor-signature {
            position: relative;
            max-height: 80px;
            max-width: 250px;
            height: auto;
            width: auto;
            display: block;
            margin: 0 auto;
            z-index: 1;
        }

        .signature-with-image .signature-line {
            margin-top: -25px;
            text-align: center;
            position: relative;
            z-index: 0;
        }

        .print-footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            font-size: 9pt;
            color: #64748b;
        }

        .print-footer p {
            margin: 3px 0;
        }
    }
</style>
@endpush
@endsection
