<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment {{ ucfirst($action) }}</title>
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
            @if($action === 'confirmed')
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            @elseif($action === 'cancelled')
                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            @elseif($action === 'completed')
                background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            @else
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            @endif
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
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        .status-completed {
            background: #cce5ff;
            color: #004085;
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
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-info {
            background: #cce5ff;
            color: #004085;
            border: 1px solid #b3d7ff;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>
            @if($action === 'confirmed')
                ✅ Appointment Confirmed
            @elseif($action === 'cancelled')
                ❌ Appointment Cancelled
            @elseif($action === 'completed')
                ✅ Appointment Completed
            @else
                📅 Appointment Updated
            @endif
        </h1>
        <p>Your appointment status has been updated</p>
    </div>

    <div class="content">
        <p>Dear {{ $patient->name }},</p>
        
        @if($action === 'confirmed')
            <div class="alert alert-success">
                <strong>Good news!</strong> Your appointment with Dr. {{ $doctor->name }} has been confirmed.
            </div>
        @elseif($action === 'cancelled')
            <div class="alert alert-danger">
                <strong>Important:</strong> Your appointment with Dr. {{ $doctor->name }} has been cancelled.
            </div>
        @elseif($action === 'completed')
            <div class="alert alert-info">
                <strong>Thank you!</strong> Your appointment with Dr. {{ $doctor->name }} has been completed.
            </div>
        @else
            <p>Your appointment with <strong>Dr. {{ $doctor->name }}</strong> has been updated.</p>
        @endif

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
                    <span class="status status-{{ $appointment->status }}">{{ ucfirst($appointment->status) }}</span>
                </span>
            </div>
            @if($appointment->notes)
            <div class="detail-row">
                <span class="label">Notes:</span>
                <span class="value">{{ $appointment->notes }}</span>
            </div>
            @endif
        </div>

        @if($action === 'confirmed')
            <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <h4 style="margin: 0 0 10px 0; color: #1976d2;">📋 Appointment Reminders:</h4>
                <ul style="margin: 0; padding-left: 20px;">
                    <li>Please arrive 15 minutes before your appointment time</li>
                    <li>Bring a valid ID and insurance card</li>
                    <li>Bring any relevant medical records or test results</li>
                    <li>If you need to cancel or reschedule, please contact us at least 24 hours in advance</li>
                </ul>
            </div>
        @elseif($action === 'cancelled')
            <div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <h4 style="margin: 0 0 10px 0; color: #856404;">📞 Need to Reschedule?</h4>
                <p style="margin: 0;">If you would like to schedule a new appointment, please contact our clinic or use our online booking system.</p>
            </div>
        @elseif($action === 'completed')
            <div style="background: #e8f5e8; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <h4 style="margin: 0 0 10px 0; color: #2e7d32;">💊 Follow-up Care:</h4>
                <p style="margin: 0;">Please follow any instructions provided by your doctor. If you have any questions about your treatment, don't hesitate to contact us.</p>
            </div>
        @endif

        <div style="text-align: center;">
            <a href="{{ url('/patient/appointments') }}" class="button">View My Appointments</a>
        </div>

        <p>If you have any questions, please contact our clinic.</p>
        
        <p>Thank you for choosing {{ config('app.name') }}!</p>
    </div>

    <div class="footer">
        <p>{{ config('app.name') }} | Your Health, Our Priority</p>
        <p>This is an automated message. Please do not reply to this email.</p>
    </div>
</body>
</html>
