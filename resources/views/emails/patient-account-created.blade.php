<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to LifeClinic Medical</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        .container {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #10b981;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #10b981;
            margin-bottom: 10px;
        }
        .welcome-title {
            color: #1f2937;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .credentials-box {
            background-color: #f3f4f6;
            border-left: 4px solid #10b981;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .credential-item {
            margin: 10px 0;
            font-size: 16px;
        }
        .credential-label {
            font-weight: bold;
            color: #374151;
        }
        .credential-value {
            color: #1f2937;
            background-color: #e5e7eb;
            padding: 5px 10px;
            border-radius: 4px;
            font-family: monospace;
            display: inline-block;
            margin-left: 10px;
        }
        .login-button {
            display: inline-block;
            background-color: #10b981;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
        .login-button:hover {
            background-color: #059669;
        }
        .info-section {
            background-color: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .contact-info {
            margin: 20px 0;
            padding: 15px;
            background-color: #f9fafb;
            border-radius: 5px;
        }
        .doctor-info {
            background-color: #eff6ff;
            border: 1px solid #3b82f6;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏥 LifeClinic Medical Center</div>
            <p style="color: #6b7280; margin: 0;">Excellence in Healthcare</p>
        </div>

        <h1 class="welcome-title">Welcome to LifeClinic Medical, {{ $patient->name }}!</h1>

        <p>We are pleased to welcome you as a new patient at LifeClinic Medical Center. Your patient account has been created @if($doctor) by Dr. {{ $doctor->name }} @else by our medical team @endif.</p>

        <div class="credentials-box">
            <h3 style="margin-top: 0; color: #1f2937;">Your Account Credentials</h3>
            <div class="credential-item">
                <span class="credential-label">Email:</span>
                <span class="credential-value">{{ $patient->email }}</span>
            </div>
            <div class="credential-item">
                <span class="credential-label">Password:</span>
                <span class="credential-value">{{ $password }}</span>
            </div>
            <div class="credential-item">
                <span class="credential-label">Role:</span>
                <span class="credential-value">Patient</span>
            </div>
        </div>

        @if($doctor)
        <div class="doctor-info">
            <h4 style="margin-top: 0; color: #1f2937;">👨‍⚕️ Your Assigned Doctor</h4>
            <p style="margin: 5px 0;"><strong>Dr. {{ $doctor->name }}</strong></p>
            <p style="margin: 5px 0; color: #6b7280;">{{ $doctor->email }}</p>
            @if($doctor->specialization)
            <p style="margin: 5px 0; color: #6b7280;">Specialization: {{ $doctor->specialization }}</p>
            @endif
        </div>
        @endif

        <div class="info-section">
            <strong>🔒 Important Security Notice:</strong>
            <p style="margin: 10px 0 0 0;">Please change your password after your first login for security purposes. You can do this from your profile settings.</p>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/login') }}" class="login-button">Login to Your Account</a>
        </div>

        <div class="contact-info">
            <h4 style="margin-top: 0; color: #1f2937;">What You Can Do</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Book and manage your appointments</li>
                <li>View your medical history and prescriptions</li>
                <li>Access your calendar of upcoming visits</li>
                <li>Purchase medications from our online pharmacy</li>
                <li>Update your profile and contact information</li>
                <li>Communicate with your healthcare providers</li>
            </ul>
        </div>

        <div class="contact-info">
            <h4 style="margin-top: 0; color: #1f2937;">Contact Information</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li><strong>Address:</strong> 123 Medical Center Drive, Healthcare City, HC 12345</li>
                <li><strong>Phone:</strong> (555) 123-CARE</li>
                <li><strong>Emergency:</strong> (555) 911-HELP</li>
                <li><strong>Email:</strong> info@LifeClinicmedical.com</li>
                <li><strong>Hours:</strong> Mon-Fri: 8:00 AM - 8:00 PM, Sat-Sun: 9:00 AM - 5:00 PM</li>
            </ul>
        </div>

        <div class="contact-info">
            <h4 style="margin-top: 0; color: #1f2937;">Need Help?</h4>
            <p style="margin: 5px 0;">If you have any questions about your account or need assistance, please don't hesitate to contact us:</p>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li><strong>Patient Support:</strong> support@LifeClinicmedical.com</li>
                <li><strong>Technical Help:</strong> (555) 123-TECH</li>
                <li><strong>Billing Questions:</strong> billing@LifeClinicmedical.com</li>
            </ul>
        </div>

        <p>We are committed to providing you with the highest quality healthcare services. Thank you for choosing LifeClinic Medical Center for your healthcare needs.</p>

        <p style="margin-top: 30px;">
            Best regards,<br>
            <strong>LifeClinic Medical Center Team</strong>
        </p>

        <div class="footer">
            <p>© {{ date('Y') }} LifeClinic Medical Center. All rights reserved.</p>
            <p>This email contains confidential medical information. Please keep your login credentials secure.</p>
        </div>
    </div>
</body>
</html>
