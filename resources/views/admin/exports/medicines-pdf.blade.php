<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Medicines Inventory Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #6B46C1;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary {
            background-color: #e8f4fd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            color: #1e40af;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 4px;
            text-align: left;
        }
        th {
            background-color: #6B46C1;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status {
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        .status-active { background-color: #d4edda; color: #155724; }
        .status-inactive { background-color: #f8d7da; color: #721c24; }
        .status-discontinued { background-color: #e2e3e5; color: #383d41; }
        .stock-low { background-color: #fff3cd; color: #856404; }
        .stock-out { background-color: #f8d7da; color: #721c24; }
        .stock-ok { background-color: #d4edda; color: #155724; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Medicines Inventory Report</h1>
        <p>Generated on {{ $exportDate }}</p>
    </div>

    <div class="summary">
        <h3>Inventory Summary</h3>
        <p><strong>Total Medicines:</strong> {{ $medicines->count() }}</p>
        <p><strong>Active Medicines:</strong> {{ $medicines->where('status', 'active')->count() }}</p>
        <p><strong>Low Stock Items:</strong> {{ $medicines->filter(function($m) { return $m->isLowStock(); })->count() }}</p>
        <p><strong>Expired Items:</strong> {{ $medicines->filter(function($m) { return $m->isExpired(); })->count() }}</p>
    </div>

    @if($medicines->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Form</th>
                <th>Strength</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Min Level</th>
                <th>Status</th>
                <th>Expiry</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicines as $index => $medicine)
            <tr>
                <td>
                    <strong>{{ $medicine->name }}</strong>
                    @if($medicine->generic_name)
                        <br><small>{{ $medicine->generic_name }}</small>
                    @endif
                </td>
                <td>{{ $medicine->category ?? 'N/A' }}</td>
                <td>{{ $medicine->dosage_form }}</td>
                <td>{{ $medicine->strength }}</td>
                <td>${{ number_format($medicine->unit_price, 2) }}</td>
                <td>
                    {{ $medicine->stock_quantity }}
                    @if($medicine->isLowStock())
                        <span class="status stock-low">LOW</span>
                    @elseif($medicine->stock_quantity <= 0)
                        <span class="status stock-out">OUT</span>
                    @else
                        <span class="status stock-ok">OK</span>
                    @endif
                </td>
                <td>{{ $medicine->minimum_stock_level }}</td>
                <td><span class="status status-{{ $medicine->status }}">{{ ucfirst($medicine->status) }}</span></td>
                <td>
                    @if($medicine->expiry_date)
                        {{ $medicine->expiry_date->format('Y-m-d') }}
                        @if($medicine->isExpired())
                            <br><span class="status stock-out">EXPIRED</span>
                        @elseif($medicine->isNearExpiry())
                            <br><span class="status stock-low">NEAR EXPIRY</span>
                        @endif
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $medicine->supplier ?? 'N/A' }}</td>
            </tr>
            @if(($index + 1) % 15 == 0 && $index + 1 < $medicines->count())
                </tbody>
            </table>
            <div class="page-break"></div>
            <table>
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Category</th>
                        <th>Form</th>
                        <th>Strength</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Min Level</th>
                        <th>Status</th>
                        <th>Expiry</th>
                        <th>Supplier</th>
                    </tr>
                </thead>
                <tbody>
            @endif
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px;">
        <h3 style="color: #6B46C1; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Inventory Analysis</h3>
        
        <div style="display: table; width: 100%; margin-top: 15px;">
            <div style="display: table-row;">
                <div style="display: table-cell; width: 50%; padding-right: 20px;">
                    <h4 style="color: #333; margin-bottom: 10px;">Categories</h4>
                    @php
                        $categories = $medicines->groupBy('category')->map->count()->sortDesc();
                    @endphp
                    @foreach($categories->take(5) as $category => $count)
                        <p style="margin: 5px 0;"><strong>{{ $category ?? 'Uncategorized' }}:</strong> {{ $count }} medicines</p>
                    @endforeach
                </div>
                
                <div style="display: table-cell; width: 50%;">
                    <h4 style="color: #333; margin-bottom: 10px;">Stock Alerts</h4>
                    @php
                        $lowStock = $medicines->filter(function($m) { return $m->isLowStock(); });
                        $expired = $medicines->filter(function($m) { return $m->isExpired(); });
                        $nearExpiry = $medicines->filter(function($m) { return $m->isNearExpiry(); });
                    @endphp
                    <p style="margin: 5px 0;"><strong>Low Stock:</strong> {{ $lowStock->count() }} items</p>
                    <p style="margin: 5px 0;"><strong>Expired:</strong> {{ $expired->count() }} items</p>
                    <p style="margin: 5px 0;"><strong>Near Expiry:</strong> {{ $nearExpiry->count() }} items</p>
                    <p style="margin: 5px 0;"><strong>Total Value:</strong> ${{ number_format($medicines->sum(function($m) { return $m->unit_price * $m->stock_quantity; }), 2) }}</p>
                </div>
            </div>
        </div>
    </div>
    @else
        <p style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">No medicines found in inventory.</p>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the Clinic Management System.</p>
        <p>For any questions or concerns, please contact the clinic administration.</p>
    </div>
</body>
</html>
