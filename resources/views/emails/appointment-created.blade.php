<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Appointment Scheduled</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .appointment-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: 20px 0;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            color: #333;
        }
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
            color: #666;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏥 New Appointment Scheduled</h1>
        <p>Your appointment has been scheduled successfully</p>
    </div>

    <div class="content">
        <p>Dear {{ $patient->name }},</p>
        
        <p>Your appointment has been scheduled by <strong>Dr. {{ $doctor->name }}</strong>. Here are the details:</p>

        <div class="appointment-card">
            <div class="detail-row">
                <span class="label">Doctor:</span>
                <span class="value">Dr. {{ $doctor->name }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Date:</span>
                <span class="value">{{ $appointment->appointment_date->format('l, F j, Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Time:</span>
                <span class="value">{{ $appointment->appointment_time }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Type:</span>
                <span class="value">{{ $appointment->appointment_type }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Status:</span>
                <span class="value">
                    <span class="status status-confirmed">{{ ucfirst($appointment->status) }}</span>
                </span>
            </div>
            @if($appointment->notes)
            <div class="detail-row">
                <span class="label">Notes:</span>
                <span class="value">{{ $appointment->notes }}</span>
            </div>
            @endif
            @if($appointment->symptoms)
            <div class="detail-row">
                <span class="label">Symptoms:</span>
                <span class="value">{{ $appointment->symptoms }}</span>
            </div>
            @endif
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/patient/appointments') }}" class="button">View My Appointments</a>
        </div>

        <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h4 style="margin: 0 0 10px 0; color: #1976d2;">📋 Important Reminders:</h4>
            <ul style="margin: 0; padding-left: 20px;">
                <li>Please arrive 15 minutes before your appointment time</li>
                <li>Bring a valid ID and insurance card</li>
                <li>Bring any relevant medical records or test results</li>
                <li>If you need to cancel or reschedule, please contact us at least 24 hours in advance</li>
            </ul>
        </div>

        <p>If you have any questions or need to make changes to your appointment, please contact our clinic.</p>
        
        <p>Thank you for choosing {{ config('app.name') }}!</p>
    </div>

    <div class="footer">
        <p>{{ config('app.name') }} | Your Health, Our Priority</p>
        <p>This is an automated message. Please do not reply to this email.</p>
    </div>
</body>
</html>
