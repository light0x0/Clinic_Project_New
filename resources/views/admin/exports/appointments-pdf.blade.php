<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Appointments Report</title>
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
        .status {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .status-completed { background-color: #d4edda; color: #155724; }
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; }
        .status-confirmed { background-color: #d1ecf1; color: #0c5460; }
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
        <h1>Appointments Report</h1>
        <p>Generated on {{ $exportDate }}</p>
    </div>

    @if(isset($filters) && (isset($filters['date_from']) || isset($filters['date_to']) || isset($filters['status']) || isset($filters['doctor_id'])))
    <div class="filters">
        <h3>Applied Filters:</h3>
        @if(isset($filters['date_from']) && $filters['date_from'])
            <p><strong>Date From:</strong> {{ $filters['date_from'] }}</p>
        @endif
        @if(isset($filters['date_to']) && $filters['date_to'])
            <p><strong>Date To:</strong> {{ $filters['date_to'] }}</p>
        @endif
        @if(isset($filters['status']) && $filters['status'])
            <p><strong>Status:</strong> {{ ucfirst($filters['status']) }}</p>
        @endif
        @if(isset($filters['doctor_id']) && $filters['doctor_id'])
            <p><strong>Doctor ID:</strong> {{ $filters['doctor_id'] }}</p>
        @endif
    </div>
    @endif

    <div class="summary">
        <h3>Summary</h3>
        <p><strong>Total Appointments:</strong> {{ $appointments->count() }}</p>
        @php
            $statusCounts = $appointments->groupBy('status')->map->count();
        @endphp
        @foreach($statusCounts as $status => $count)
            <p><strong>{{ ucfirst($status) }}:</strong> {{ $count }}</p>
        @endforeach
    </div>

    @if($appointments->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Type</th>
                <th>Status</th>
                <th>Symptoms</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $index => $appointment)
            <tr>
                <td>{{ $appointment->appointment_date->format('Y-m-d') }}</td>
                <td>{{ $appointment->appointment_time }}</td>
                <td>{{ $appointment->patient->name ?? 'N/A' }}</td>
                <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                <td>{{ $appointment->appointment_type }}</td>
                <td><span class="status status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td>
                <td>{{ $appointment->symptoms ?? 'N/A' }}</td>
                <td>{{ $appointment->location ?? 'N/A' }}</td>
            </tr>
            @if(($index + 1) % 20 == 0 && $index + 1 < $appointments->count())
                </tbody>
            </table>
            <div class="page-break"></div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Symptoms</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
            @endif
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 30px;">
        <h3 style="color: #6B46C1; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Appointment Statistics</h3>
        
        <div style="display: table; width: 100%; margin-top: 15px;">
            <div style="display: table-row;">
                <div style="display: table-cell; width: 50%; padding-right: 20px;">
                    <h4 style="color: #333; margin-bottom: 10px;">Status Distribution</h4>
                    @foreach($statusCounts as $status => $count)
                        <p style="margin: 5px 0;"><strong>{{ ucfirst($status) }}:</strong> {{ $count }} ({{ round(($count / $appointments->count()) * 100, 1) }}%)</p>
                    @endforeach
                </div>
                
                <div style="display: table-cell; width: 50%;">
                    <h4 style="color: #333; margin-bottom: 10px;">Appointment Types</h4>
                    @php
                        $typeCounts = $appointments->groupBy('appointment_type')->map->count();
                    @endphp
                    @foreach($typeCounts as $type => $count)
                        <p style="margin: 5px 0;"><strong>{{ $type }}:</strong> {{ $count }} ({{ round(($count / $appointments->count()) * 100, 1) }}%)</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @else
        <p style="text-align: center; margin: 50px 0; font-size: 16px; color: #666;">No appointments found matching the specified criteria.</p>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the Clinic Management System.</p>
        <p>For any questions or concerns, please contact the clinic administration.</p>
    </div>
</body>
</html>
