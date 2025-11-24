<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: #2563eb;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background: #f9fafb;
            padding: 20px;
            border: 1px solid #e5e7eb;
        }
        .prescription-box {
            background: white;
            padding: 20px;
            border-left: 4px solid #2563eb;
            margin: 20px 0;
        }
        .medication-name {
            font-size: 20px;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
        }
        .detail-row {
            margin: 8px 0;
        }
        .label {
            font-weight: bold;
            color: #64748b;
        }
        .instructions {
            background: #eff6ff;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
        }
        .warning {
            background: #fef2f2;
            padding: 15px;
            border-left: 4px solid #dc2626;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>Pediatric Medical Clinic</p>
    </div>

    <div class="content">
        <h2>Prescription for {{ $prescription->patient->full_name }}</h2>
        
        <p>Dear Parent/Guardian,</p>
        
        <p>This is a prescription for your child. Please present this email at the clinic pharmacy to receive the medication.</p>

        <div class="prescription-box">
            <div class="medication-name">
                ℞ {{ $prescription->medication_name }}
                @if($prescription->generic_name)
                    <span style="font-size: 14px; color: #64748b;">({{ $prescription->generic_name }})</span>
                @endif
            </div>

            @if($prescription->strength || $prescription->form)
                <div class="detail-row">
                    @if($prescription->strength)
                        <span class="label">Strength:</span> {{ $prescription->strength }}
                    @endif
                    @if($prescription->form)
                        <span class="label">Form:</span> {{ ucfirst($prescription->form) }}
                    @endif
                </div>
            @endif

            <div class="detail-row">
                <span class="label">Dosage:</span> {{ $prescription->dosage }}
            </div>

            <div class="detail-row">
                <span class="label">Frequency:</span> {{ $prescription->frequency }}
            </div>

            @if($prescription->timing)
                <div class="detail-row">
                    <span class="label">Timing:</span> {{ ucfirst(str_replace('_', ' ', $prescription->timing)) }}
                </div>
            @endif

            @if($prescription->duration_days)
                <div class="detail-row">
                    <span class="label">Duration:</span> {{ $prescription->duration_days }} days
                </div>
            @endif

            @if($prescription->quantity)
                <div class="detail-row">
                    <span class="label">Quantity:</span> {{ $prescription->quantity }} {{ $prescription->unit ?? 'unit(s)' }}
                </div>
            @endif

            @if($prescription->instructions)
                <div class="instructions">
                    <strong>Instructions:</strong><br>
                    {{ $prescription->instructions }}
                </div>
            @endif

            @if($prescription->warnings)
                <div class="warning">
                    <strong>⚠️ Warnings:</strong><br>
                    {{ $prescription->warnings }}
                </div>
            @endif

            @if($prescription->indication)
                <div class="detail-row">
                    <span class="label">Indication:</span> {{ $prescription->indication }}
                </div>
            @endif
        </div>

        <div style="background: white; padding: 15px; border-radius: 4px;">
            <div class="detail-row">
                <span class="label">Prescribed By:</span> Dr. {{ $prescription->prescriber->name }}
            </div>
            <div class="detail-row">
                <span class="label">Date:</span> {{ $prescription->created_at->format('F d, Y') }}
            </div>
            <div class="detail-row">
                <span class="label">Prescription #:</span> {{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <p style="margin-top: 20px;">
            <strong>Important:</strong> Please follow the prescribed dosage and consult your doctor if you experience any adverse effects.
        </p>

        @if($prescription->is_custom)
            <p style="background: #fef3c7; padding: 10px; border-radius: 4px; margin-top: 10px;">
                <strong>Note:</strong> This medication is not available in our clinic pharmacy. You may purchase it from an external pharmacy.
            </p>
        @endif
    </div>

    <div class="footer">
        <p>This is an automated email from {{ config('app.name') }}.</p>
        <p>Please do not reply to this email.</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
