<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>All Patients Report</title>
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
        <h1>All Patients Report</h1>
        <p>Generated on {{ $exportDate }}</p>
    </div>

    @if(isset($filters) && (isset($filters['gender']) || isset($filters['age_from']) || isset($filters['age_to'])))
    <div class="filters">
        <h3>Applied Filters:</h3>
        @if(isset($filters['gender']) && $filters['gender'])
            <p><strong>Gender:</strong> {{ ucfirst($filters['gender']) }}</p>
        @endif
        @if(isset($filters['age_from']) && $filters['age_from'])
            <p><strong>Age From:</strong> {{ $filters['age_from'] }} years</p>
        @endif
        @if(isset($filters['age_to']) && $filters['age_to'])
            <p><strong>Age To:</strong> {{ $filters['age_to'] }} years</p>
        @endif
    </div>
    @endif

    <div class="summary">
        <h3>Summary</h3>
        <p><strong>Total Patients:</strong> {{ $patients->count() }}</p>
        <p><strong>Total Appointments:</strong> {{ $patients->sum('appointments_count') }}</p>
        <p><strong>Total Prescriptions:</strong> {{ $patients->sum('prescriptions_count') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Blood Type</th>
                <th>Appointments</th>
                <th>Prescriptions</th>
                <th>Registered</th>
            </tr>
        </thead>
        <tbody>
            @foreach($patients as $index => $patient)
            <tr>
                <td>{{ $patient->name }}</td>
                <td>{{ $patient->email }}</td>
                <td>{{ $patient->age ?? 'N/A' }}</td>
                <td>{{ ucfirst($patient->gender ?? 'N/A') }}</td>
                <td>{{ $patient->phone ?? 'N/A' }}</td>
                <td>{{ $patient->blood_type ?? 'N/A' }}</td>
                <td>{{ $patient->appointments_count }}</td>
                <td>{{ $patient->prescriptions_count }}</td>
                <td>{{ $patient->created_at->format('Y-m-d') }}</td>
            </tr>
            @if(($index + 1) % 25 == 0 && $index + 1 < $patients->count())
                </tbody>
            </table>
            <div class="page-break"></div>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Blood Type</th>
                        <th>Appointments</th>
                        <th>Prescriptions</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
            @endif
            @endforeach
        </tbody>
    </table>

    @if($patients->count() > 0)
    <div style="margin-top: 30px;">
        <h3 style="color: #6B46C1; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Patient Statistics</h3>
        
        <div style="display: table; width: 100%; margin-top: 15px;">
            <div style="display: table-row;">
                <div style="display: table-cell; width: 50%; padding-right: 20px;">
                    <h4 style="color: #333; margin-bottom: 10px;">Gender Distribution</h4>
                    @php
                        $genderStats = $patients->groupBy('gender')->map->count();
                    @endphp
                    @foreach($genderStats as $gender => $count)
                        <p style="margin: 5px 0;"><strong>{{ ucfirst($gender ?? 'Unknown') }}:</strong> {{ $count }} ({{ round(($count / $patients->count()) * 100, 1) }}%)</p>
                    @endforeach
                </div>
                
                <div style="display: table-cell; width: 50%;">
                    <h4 style="color: #333; margin-bottom: 10px;">Age Distribution</h4>
                    @php
                        $ageGroups = $patients->filter(function($p) { return $p->age; })->groupBy(function($patient) {
                            if ($patient->age < 18) return '0-17';
                            if ($patient->age < 30) return '18-29';
                            if ($patient->age < 50) return '30-49';
                            if ($patient->age < 65) return '50-64';
                            return '65+';
                        })->map->count();
                    @endphp
                    @foreach($ageGroups as $ageGroup => $count)
                        <p style="margin: 5px 0;"><strong>{{ $ageGroup }}:</strong> {{ $count }} ({{ round(($count / $patients->count()) * 100, 1) }}%)</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="footer">
        <p>This report was generated automatically by the Clinic Management System.</p>
        <p>For any questions or concerns, please contact the clinic administration.</p>
    </div>
</body>
</html>
