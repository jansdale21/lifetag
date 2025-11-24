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
        .alert-box {
            background-color: #fef2f2;
            border-left: 4px solid #dc2626;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: white;
        }
        .items-table th, .items-table td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
        }
        .items-table th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        .low-stock {
            color: #dc2626;
            font-weight: bold;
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
        <h1>⚠️ Low Stock Alert</h1>
    </div>
    
    <div class="content">
        <div class="alert-box">
            <strong>Immediate Action Required!</strong>
            <p>The following {{ count($lowStockItems) }} item(s) are running low on stock and need immediate attention.</p>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Current Quantity</th>
                    <th>Threshold</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowStockItems as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td class="low-stock">{{ $item->quantity }} {{ $item->unit ?? '' }}</td>
                    <td>{{ $item->minimum_stock }} {{ $item->unit ?? '' }}</td>
                    <td>
                        @if($item->quantity == 0)
                            <span style="color: #dc2626;">Out of Stock</span>
                        @else
                            <span style="color: #f59e0b;">Low Stock</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <p><strong>Recommended Actions:</strong></p>
        <ul>
            <li>Place orders for the items listed above</li>
            <li>Update inventory thresholds if needed</li>
            <li>Check for alternative suppliers if necessary</li>
            <li>Consider temporarily limiting usage of critically low items</li>
        </ul>
        
        <p>Please take action as soon as possible to avoid disruptions in service.</p>
    </div>
    
    <div class="footer">
        <p>This is an automated alert from the inventory management system.</p>
        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
    </div>
</body>
</html>
