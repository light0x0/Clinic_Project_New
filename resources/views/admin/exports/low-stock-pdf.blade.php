<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Low Stock Medicines Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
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
            color: #dc2626;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .alert {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert h3 {
            margin: 0 0 10px 0;
            color: #dc2626;
            font-size: 16px;
        }
        .summary {
            background-color: #fff3cd;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            color: #856404;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #dc2626;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #fef2f2;
        }
        .status {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .stock-critical { background-color: #dc2626; color: white; }
        .stock-low { background-color: #f59e0b; color: white; }
        .stock-out { background-color: #991b1b; color: white; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .urgent {
            background-color: #fee2e2 !important;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚠️ Low Stock Medicines Alert</h1>
        <p>Generated on {{ $exportDate }}</p>
    </div>

    @if($medicines->count() > 0)
    <div class="alert">
        <h3>🚨 Immediate Attention Required</h3>
        <p>The following medicines are running low on stock and require immediate restocking to avoid disruption in patient care.</p>
    </div>

    <div class="summary">
        <h3>Stock Alert Summary</h3>
        <p><strong>Total Low Stock Items:</strong> {{ $medicines->count() }}</p>
        <p><strong>Out of Stock:</strong> {{ $medicines->where('stock_quantity', '<=', 0)->count() }}</p>
        <p><strong>Critical Level:</strong> {{ $medicines->filter(function($m) { return $m->stock_quantity > 0 && $m->stock_quantity <= ($m->minimum_stock_level * 0.5); })->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Priority</th>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Current Stock</th>
                <th>Min Level</th>
                <th>Shortage</th>
                <th>Unit Price</th>
                <th>Reorder Cost</th>
                <th>Supplier</th>
                <th>Last Updated</th>
            </tr>
        </thead>
        <tbody>
            @foreach($medicines->sortBy('stock_quantity') as $medicine)
            <tr class="{{ $medicine->stock_quantity <= 0 ? 'urgent' : '' }}">
                <td>
                    @if($medicine->stock_quantity <= 0)
                        <span class="status stock-out">URGENT</span>
                    @elseif($medicine->stock_quantity <= ($medicine->minimum_stock_level * 0.5))
                        <span class="status stock-critical">CRITICAL</span>
                    @else
                        <span class="status stock-low">LOW</span>
                    @endif
                </td>
                <td>
                    <strong>{{ $medicine->name }}</strong>
                    <br><small>{{ $medicine->dosage_form }} - {{ $medicine->strength }}</small>
                    @if($medicine->generic_name)
                        <br><small style="color: #666;">{{ $medicine->generic_name }}</small>
                    @endif
                </td>
                <td>{{ $medicine->category ?? 'N/A' }}</td>
                <td style="text-align: center; font-weight: bold; color: {{ $medicine->stock_quantity <= 0 ? '#dc2626' : '#f59e0b' }};">
                    {{ $medicine->stock_quantity }}
                </td>
                <td style="text-align: center;">{{ $medicine->minimum_stock_level }}</td>
                <td style="text-align: center; font-weight: bold; color: #dc2626;">
                    {{ max(0, $medicine->minimum_stock_level - $medicine->stock_quantity) }}
                </td>
                <td style="text-align: right;">${{ number_format($medicine->unit_price, 2) }}</td>
                <td style="text-align: right; font-weight: bold;">
                    ${{ number_format($medicine->unit_price * max(0, $medicine->minimum_stock_level - $medicine->stock_quantity), 2) }}
                </td>
                <td>{{ $medicine->supplier ?? 'N/A' }}</td>
                <td>{{ $medicine->updated_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f3f4f6; font-weight: bold;">
                <td colspan="7" style="text-align: right; padding-right: 10px;">Total Estimated Reorder Cost:</td>
                <td style="text-align: right; font-size: 12px; color: #dc2626;">
                    ${{ number_format($medicines->sum(function($m) { return $m->unit_price * max(0, $m->minimum_stock_level - $m->stock_quantity); }), 2) }}
                </td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px;">
        <h3 style="color: #dc2626; border-bottom: 1px solid #ddd; padding-bottom: 5px;">📋 Recommended Actions</h3>
        
        <div style="background-color: #f9fafb; padding: 15px; border-radius: 5px; margin-top: 15px;">
            <h4 style="color: #374151; margin-bottom: 10px;">Immediate Actions Required:</h4>
            <ul style="margin: 0; padding-left: 20px;">
                <li style="margin-bottom: 5px;">Contact suppliers for urgent restocking of out-of-stock items</li>
                <li style="margin-bottom: 5px;">Review minimum stock levels for frequently depleted medicines</li>
                <li style="margin-bottom: 5px;">Consider alternative suppliers for critical medicines</li>
                <li style="margin-bottom: 5px;">Implement automated reorder alerts for future prevention</li>
                <li style="margin-bottom: 5px;">Update inventory management procedures</li>
            </ul>
        </div>

        <div style="display: table; width: 100%; margin-top: 20px;">
            <div style="display: table-row;">
                <div style="display: table-cell; width: 50%; padding-right: 20px;">
                    <h4 style="color: #374151; margin-bottom: 10px;">Most Critical Categories</h4>
                    @php
                        $criticalCategories = $medicines->groupBy('category')->map->count()->sortDesc();
                    @endphp
                    @foreach($criticalCategories->take(5) as $category => $count)
                        <p style="margin: 5px 0;"><strong>{{ $category ?? 'Uncategorized' }}:</strong> {{ $count }} items</p>
                    @endforeach
                </div>
                
                <div style="display: table-cell; width: 50%;">
                    <h4 style="color: #374151; margin-bottom: 10px;">Top Suppliers to Contact</h4>
                    @php
                        $suppliers = $medicines->groupBy('supplier')->map->count()->sortDesc();
                    @endphp
                    @foreach($suppliers->take(5) as $supplier => $count)
                        <p style="margin: 5px 0;"><strong>{{ $supplier ?? 'Unknown Supplier' }}:</strong> {{ $count }} items</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @else
        <div style="text-align: center; margin: 50px 0; padding: 30px; background-color: #d1fae5; border-radius: 10px;">
            <h3 style="color: #065f46; margin-bottom: 10px;">✅ All Good!</h3>
            <p style="font-size: 16px; color: #047857;">No medicines are currently running low on stock.</p>
            <p style="color: #059669;">Your inventory levels are well maintained.</p>
        </div>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the Clinic Management System.</p>
        <p><strong>⚠️ This is a critical inventory alert - immediate action may be required.</strong></p>
    </div>
</body>
</html>
