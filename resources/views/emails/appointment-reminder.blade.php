<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            background-color: #2563eb;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
            border-radius: 0 0 8px 8px;
        }
        .appointment-details {
            background-color: white;
            padding: 20px;
            margin: 20px 0;
            border-radius: 8px;
            border-left: 4px solid #2563eb;
        }
        .detail-row {
            margin: 10px 0;
        }
        .label {
            font-weight: bold;
            color: #4b5563;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Appointment Reminder</h1>
    </div>
    
    <div class="content">
        <p>Dear {{ $appointment->patient->parents->first()?->name ?? 'Parent/Guardian' }},</p>
        
        <p>This is a friendly reminder about your child's upcoming appointment.</p>
        
        <div class="appointment-details">
            <div class="detail-row">
                <span class="label">Patient:</span> {{ $appointment->patient->full_name }}
            </div>
            <div class="detail-row">
                <span class="label">Date:</span> {{ $appointment->appointment_date->format('F d, Y') }}
            </div>
            <div class="detail-row">
                <span class="label">Time:</span> {{ $appointment->appointment_time }}
            </div>
            @if($appointment->purpose)
            <div class="detail-row">
                <span class="label">Purpose:</span> {{ $appointment->purpose }}
            </div>
            @endif
            @if($appointment->notes)
            <div class="detail-row">
                <span class="label">Notes:</span> {{ $appointment->notes }}
            </div>
            @endif
        </div>
        
        <p><strong>Please remember to:</strong></p>
        <ul>
            <li>Arrive 10 minutes early</li>
            <li>Bring your child's health card and any relevant documents</li>
            <li>Inform us if you need to reschedule</li>
        </ul>
        
        <p>If you have any questions or need to reschedule, please contact us as soon as possible.</p>
        
        <p>Thank you!</p>
    </div>
    
    <div class="footer">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
