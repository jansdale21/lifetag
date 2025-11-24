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
            background-color: #dc2626;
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
        .alert-badge {
            display: inline-block;
            background-color: #dc2626;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .message-box {
            background-color: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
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
        <h1>🚨 Immediate Action Required</h1>
    </div>
    
    <div class="content">
        <span class="alert-badge">URGENT</span>
        
        <h2 style="color: #dc2626; margin-top: 10px;">{{ $title }}</h2>
        
        <div class="message-box">
            <p style="font-size: 16px; margin: 0;">{{ $message }}</p>
        </div>
        
        @if(!empty($data))
        <div style="background-color: white; padding: 20px; margin: 20px 0; border-radius: 8px;">
            <h3>Additional Details:</h3>
            @foreach($data as $key => $value)
            <p><strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong> 
                @if(is_array($value))
                    {{ implode(', ', $value) }}
                @else
                    {{ $value }}
                @endif
            </p>
            @endforeach
        </div>
        @endif
        
        <p style="color: #dc2626; font-weight: bold;">⚠️ This matter requires your immediate attention.</p>
        
        <p>Please log in to the system to take necessary action or contact the appropriate department immediately.</p>
    </div>
    
    <div class="footer">
        <p>This is an automated urgent notification.</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
