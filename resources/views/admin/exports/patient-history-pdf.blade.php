<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Patient History Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
        .patient-info {
            background-color: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .patient-info h2 {
            margin-top: 0;
            color: #333;
            font-size: 18px;
        }
        .info-grid {
            display: table;
            width: 100%;
        }
        .info-row {
            display: table-row;
        }
        .info-label, .info-value {
            display: table-cell;
            padding: 3px 10px 3px 0;
            vertical-align: top;
        }
        .info-label {
            font-weight: bold;
            width: 30%;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h3 {
            color: #6B46C1;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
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
            font-size: 10px;
            font-weight: bold;
        }
        .status-completed { background-color: #d4edda; color: #155724; }
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; }
        .status-active { background-color: #d1ecf1; color: #0c5460; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Patient Medical History Report</h1>
        <p>Generated on {{ $exportDate }}</p>
    </div>

    <div class="patient-info">
        <h2>Patient Information</h2>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Name:</div>
                <div class="info-value">{{ $patient->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email:</div>
                <div class="info-value">{{ $patient->email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Age:</div>
                <div class="info-value">{{ $patient->age ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Gender:</div>
                <div class="info-value">{{ ucfirst($patient->gender ?? 'N/A') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Phone:</div>
                <div class="info-value">{{ $patient->phone ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Blood Type:</div>
                <div class="info-value">{{ $patient->blood_type ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Height:</div>
                <div class="info-value">{{ $patient->height ? $patient->height . ' cm' : 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Weight:</div>
                <div class="info-value">{{ $patient->weight ? $patient->weight . ' kg' : 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Allergies:</div>
                <div class="info-value">{{ $patient->allergies ?? 'None reported' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Medical Conditions:</div>
                <div class="info-value">{{ $patient->medical_conditions ?? 'None reported' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Emergency Contact:</div>
                <div class="info-value">{{ $patient->emergency_contact_name ?? 'N/A' }} {{ $patient->emergency_contact_phone ? '(' . $patient->emergency_contact_phone . ')' : '' }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>Appointment History ({{ $appointments->count() }} appointments)</h3>
        @if($appointments->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Doctor</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Symptoms</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                    <tr>
                        <td>{{ $appointment->appointment_date->format('Y-m-d') }}</td>
                        <td>{{ $appointment->appointment_time }}</td>
                        <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                        <td>{{ $appointment->appointment_type }}</td>
                        <td><span class="status status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span></td>
                        <td>{{ $appointment->symptoms ?? 'N/A' }}</td>
                        <td>{{ $appointment->notes ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>No appointments found.</p>
        @endif
    </div>

    <div class="section">
        <h3>Prescription History ({{ $prescriptions->count() }} prescriptions)</h3>
        @if($prescriptions->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Doctor</th>
                        <th>Medication</th>
                        <th>Dosage</th>
                        <th>Frequency</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prescriptions as $prescription)
                    <tr>
                        <td>{{ $prescription->prescribed_date->format('Y-m-d') }}</td>
                        <td>{{ $prescription->doctor->name ?? 'N/A' }}</td>
                        <td>{{ $prescription->medication }}</td>
                        <td>{{ $prescription->dosage }}</td>
                        <td>{{ $prescription->frequency }}</td>
                        <td>{{ $prescription->duration }}</td>
                        <td><span class="status status-{{ $prescription->status }}">{{ ucfirst($prescription->status) }}</span></td>
                        <td>${{ number_format($prescription->price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <p><strong>Total Prescription Value: ${{ number_format($prescriptions->sum('price'), 2) }}</strong></p>
        @else
            <p>No prescriptions found.</p>
        @endif
    </div>

    <div class="footer">
        <p>This report was generated automatically by the Clinic Management System.</p>
        <p>For any questions or concerns, please contact the clinic administration.</p>
    </div>
</body>
</html>
