<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Revenue Report</title>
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
            color: #6B46C1;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .filters {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .filters h3 {
            margin-top: 0;
            color: #333;
            font-size: 14px;
        }
        .summary {
            background-color: #e8f4fd;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .summary h3 {
            margin: 0 0 15px 0;
            color: #1e40af;
            font-size: 18px;
            text-align: center;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-row {
            display: table-row;
        }
        .summary-cell {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 10px;
        }
        .summary-value {
            font-size: 24px;
            font-weight: bold;
            color: #059669;
            margin-bottom: 5px;
        }
        .summary-label {
            font-size: 12px;
            color: #666;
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
            background-color: #6B46C1;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .amount {
            text-align: right;
            font-weight: bold;
        }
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
        .monthly-summary {
            background-color: #f0f9ff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Revenue Report</h1>
        <p>Generated on {{ $exportDate }}</p>
    </div>

    @if(isset($filters) && (isset($filters['date_from']) || isset($filters['date_to'])))
    <div class="filters">
        <h3>Applied Filters:</h3>
        @if(isset($filters['date_from']) && $filters['date_from'])
            <p><strong>Date From:</strong> {{ $filters['date_from'] }}</p>
        @endif
        @if(isset($filters['date_to']) && $filters['date_to'])
            <p><strong>Date To:</strong> {{ $filters['date_to'] }}</p>
        @endif
    </div>
    @endif

    <div class="summary">
        <h3>Revenue Summary</h3>
        <div class="summary-grid">
            <div class="summary-row">
                <div class="summary-cell">
                    <div class="summary-value">${{ number_format($totalRevenue, 2) }}</div>
                    <div class="summary-label">Total Revenue</div>
                </div>
                <div class="summary-cell">
                    <div class="summary-value">${{ number_format($averageRevenue, 2) }}</div>
                    <div class="summary-label">Average per Prescription</div>
                </div>
                <div class="summary-cell">
                    <div class="summary-value">{{ $prescriptions->count() }}</div>
                    <div class="summary-label">Total Prescriptions</div>
                </div>
            </div>
        </div>
    </div>

    @if($monthlyRevenue->count() > 0)
    <div class="monthly-summary">
        <h3 style="color: #6B46C1; margin-bottom: 15px;">Monthly Revenue Breakdown</h3>
        <table style="margin-bottom: 0;">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Prescriptions</th>
                    <th>Revenue</th>
                    <th>Average</th>
                </tr>
            </thead>
            <tbody>
                @foreach($monthlyRevenue as $month => $data)
                <tr>
                    <td>{{ $data['month'] }}</td>
                    <td>{{ $data['count'] }}</td>
                    <td class="amount">${{ number_format($data['total'], 2) }}</td>
                    <td class="amount">${{ number_format($data['total'] / $data['count'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    @if($prescriptions->count() > 0)
    <h3 style="color: #6B46C1; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-top: 30px;">Detailed Prescription Revenue</h3>
    
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Medication</th>
                <th>Dosage</th>
                <th>Duration</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescriptions as $index => $prescription)
            <tr>
                <td>{{ $prescription->prescribed_date->format('Y-m-d') }}</td>
                <td>{{ $prescription->patient->name ?? 'N/A' }}</td>
                <td>{{ $prescription->doctor->name ?? 'N/A' }}</td>
                <td>{{ $prescription->medication }}</td>
                <td>{{ $prescription->dosage }}</td>
                <td>{{ $prescription->duration }}</td>
                <td class="amount">${{ number_format($prescription->price, 2) }}</td>
            </tr>
            @if(($index + 1) % 25 == 0 && $index + 1 < $prescriptions->count())
                </tbody>
            </table>
            <div class="page-break"></div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Medication</th>
                        <th>Dosage</th>
                        <th>Duration</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
            @endif
            @endforeach
            <tr style="background-color: #e5e7eb; font-weight: bold;">
                <td colspan="6" style="text-align: right; padding-right: 10px;">TOTAL REVENUE:</td>
                <td class="amount" style="font-size: 12px;">${{ number_format($totalRevenue, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 30px;">
        <h3 style="color: #6B46C1; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Revenue Analysis</h3>
        
        <div style="display: table; width: 100%; margin-top: 15px;">
            <div style="display: table-row;">
                <div style="display: table-cell; width: 50%; padding-right: 20px;">
                    <h4 style="color: #333; margin-bottom: 10px;">Top Medications by Revenue</h4>
                    @php
                        $topMedications = $prescriptions->groupBy('medication')
                            ->map(function($group) {
                                return [
                                    'count' => $group->count(),
                                    'revenue' => $group->sum('price')
                                ];
                            })
                            ->sortByDesc('revenue')
                            ->take(5);
                    @endphp
                    @foreach($topMedications as $medication => $data)
                        <p style="margin: 5px 0;"><strong>{{ $medication }}:</strong> ${{ number_format($data['revenue'], 2) }} ({{ $data['count'] }} prescriptions)</p>
                    @endforeach
                </div>
                
                <div style="display: table-cell; width: 50%;">
                    <h4 style="color: #333; margin-bottom: 10px;">Top Doctors by Revenue</h4>
                    @php
                        $topDoctors = $prescriptions->groupBy('doctor.name')
                            ->map(function($group) {
                                return [
                                    'count' => $group->count(),
                                    'revenue' => $group->sum('price')
                                ];
                            })
                            ->sortByDesc('revenue')
                            ->take(5);
                    @endphp
                    @foreach($topDoctors as $doctor => $data)
                        <p style="margin: 5px 0;"><strong>{{ $doctor ?? 'Unknown' }}:</strong> ${{ number_format($data['revenue'], 2) }} ({{ $data['count'] }} prescriptions)</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @else
        <p style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">No prescription revenue data found for the specified period.</p>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the Clinic Management System.</p>
        <p>For any questions or concerns, please contact the clinic administration.</p>
    </div>
</body>
</html>
