<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Prescription</title>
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
        .prescription-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: 20px 0;
            border-left: 5px solid #10b981;
        }
        .medication-name {
            font-size: 24px;
            font-weight: bold;
            color: #10b981;
            margin-bottom: 15px;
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
            background: #10b981;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            margin: 15px 0;
        }
        .instructions-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .warning-box {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>💊 New Prescription</h1>
        <p>A new prescription has been issued for you</p>
    </div>

    <div class="content">
        <p>Dear {{ $patient->name }},</p>
        
        <p>Dr. {{ $doctor->name }} has prescribed a new medication for you. Please review the details below:</p>

        <div class="prescription-card">
            <div class="medication-name">{{ $prescription->medication }}</div>
            
            <div class="detail-row">
                <span class="label">Prescribed by:</span>
                <span class="value">Dr. {{ $doctor->name }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Date Prescribed:</span>
                <span class="value">{{ $prescription->prescribed_date->format('l, F j, Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Dosage:</span>
                <span class="value">{{ $prescription->dosage }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Frequency:</span>
                <span class="value">{{ $prescription->frequency }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Duration:</span>
                <span class="value">{{ $prescription->duration }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Refills Remaining:</span>
                <span class="value">{{ $prescription->refills_remaining }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Status:</span>
                <span class="value">
                    <span class="status">{{ ucfirst($prescription->status) }}</span>
                </span>
            </div>
            @if($prescription->price)
            <div class="detail-row">
                <span class="label">Estimated Cost:</span>
                <span class="value">${{ number_format($prescription->price, 2) }}</span>
            </div>
            @endif
        </div>

        @if($prescription->instructions)
        <div class="instructions-box">
            <h4 style="margin: 0 0 10px 0; color: #856404;">📋 Special Instructions:</h4>
            <p style="margin: 0;">{{ $prescription->instructions }}</p>
        </div>
        @endif

        <div style="background: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <h4 style="margin: 0 0 10px 0; color: #1976d2;">🏥 How to Get Your Medication:</h4>
            <ol style="margin: 0; padding-left: 20px;">
                <li>Visit our online pharmacy or any partnered pharmacy</li>
                <li>Present this prescription information</li>
                <li>Provide a valid ID for verification</li>
                <li>Follow the dosage instructions carefully</li>
            </ol>
        </div>

        <div class="warning-box">
            <h4 style="margin: 0 0 10px 0;">⚠️ Important Safety Information:</h4>
            <ul style="margin: 0; padding-left: 20px;">
                <li>Take this medication exactly as prescribed</li>
                <li>Do not share this medication with others</li>
                <li>Contact your doctor if you experience any side effects</li>
                <li>Do not stop taking the medication without consulting your doctor</li>
                <li>Store the medication as directed on the label</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/patient/prescriptions') }}" class="button">View My Prescriptions</a>
            <a href="{{ url('/patient/pharmacy') }}" class="button" style="background: #667eea;">Visit Pharmacy</a>
        </div>

        <p>If you have any questions about this prescription or experience any side effects, please contact our clinic immediately.</p>
        
        <p>Thank you for choosing {{ config('app.name') }}!</p>
    </div>

    <div class="footer">
        <p>{{ config('app.name') }} | Your Health, Our Priority</p>
        <p>This is an automated message. Please do not reply to this email.</p>
    </div>
</body>
</html>
