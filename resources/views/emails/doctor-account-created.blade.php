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
            border-bottom: 3px solid #3b82f6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #3b82f6;
            margin-bottom: 10px;
        }
        .welcome-title {
            color: #1f2937;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .credentials-box {
            background-color: #f3f4f6;
            border-left: 4px solid #3b82f6;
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
            background-color: #3b82f6;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
        }
        .login-button:hover {
            background-color: #2563eb;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🏥 LifeClinic Medical Center</div>
            <p style="color: #6b7280; margin: 0;">Excellence in Healthcare</p>
        </div>

        <h1 class="welcome-title">Welcome to Our Medical Team, Dr. {{ $doctor->name }}!</h1>

        <p>We are delighted to welcome you to LifeClinic Medical Center. Your doctor account has been successfully created by our administration team.</p>

        <div class="credentials-box">
            <h3 style="margin-top: 0; color: #1f2937;">Your Account Credentials</h3>
            <div class="credential-item">
                <span class="credential-label">Email:</span>
                <span class="credential-value">{{ $doctor->email }}</span>
            </div>
            <div class="credential-item">
                <span class="credential-label">Password:</span>
                <span class="credential-value">{{ $password }}</span>
            </div>
            <div class="credential-item">
                <span class="credential-label">Role:</span>
                <span class="credential-value">Doctor</span>
            </div>
        </div>

        <div class="info-section">
            <strong>🔒 Important Security Notice:</strong>
            <p style="margin: 10px 0 0 0;">Please change your password after your first login for security purposes. You can do this from your profile settings.</p>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/login') }}" class="login-button">Login to Your Account</a>
        </div>

        <div class="contact-info">
            <h4 style="margin-top: 0; color: #1f2937;">Getting Started</h4>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>Log in to your doctor dashboard</li>
                <li>Complete your profile information</li>
                <li>Set your availability schedule</li>
                <li>Start managing patient appointments</li>
                <li>Access patient records and prescriptions</li>
            </ul>
        </div>

        <div class="contact-info">
            <h4 style="margin-top: 0; color: #1f2937;">Need Help?</h4>
            <p style="margin: 5px 0;">If you have any questions or need assistance, please contact our support team:</p>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li><strong>Email:</strong> support@LifeClinicmedical.com</li>
                <li><strong>Phone:</strong> (555) 123-CARE</li>
                <li><strong>Hours:</strong> Monday - Friday, 8:00 AM - 6:00 PM</li>
            </ul>
        </div>

        <p>We look forward to working with you and providing excellent healthcare services together.</p>

        <p style="margin-top: 30px;">
            Best regards,<br>
            <strong>LifeClinic Medical Center Administration</strong>
        </p>

        <div class="footer">
            <p>© {{ date('Y') }} LifeClinic Medical Center. All rights reserved.</p>
            <p>This email contains confidential information. Please do not share your login credentials.</p>
        </div>
    </div>
</body>
</html>
