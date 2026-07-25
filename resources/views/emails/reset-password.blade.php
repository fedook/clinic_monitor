<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Password Reset</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        .header {
            background: linear-gradient(135deg, #1a2540, #0f6fcd);
            color: white;
            padding: 20px;
            border-radius: 8px 8px 0 0;
            text-align: center;
            margin: -20px -20px 20px -20px;
        }
        .header h2 {
            margin: 0;
        }
        .content {
            background: white;
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }
        .button {
            display: inline-block;
            padding: 12px 30px;
            background: #0f6fcd;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
            font-weight: bold;
        }
        .button:hover {
            background: #0a5aab;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #666;
        }
        .note {
            background: #fff3cd;
            padding: 12px;
            border-left: 4px solid #ffc107;
            margin: 15px 0;
            border-radius: 4px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>🔐 Password Reset Request</h2>
    </div>
    
    <div class="content">
        <p>Hi {{ $userName }},</p>

        <p>We received a request to reset your password. Click the button below to create a new password:</p>

        <center>
            <a href="{{ $resetUrl }}" class="button">Reset Your Password</a>
        </center>

        <p>Or copy and paste this link in your browser:</p>
        <p style="word-break: break-all; background: #f5f5f5; padding: 10px; border-radius: 4px; font-size: 12px;">
            {{ $resetUrl }}
        </p>

        <div class="note">
            <strong>⚠️ Important:</strong> This link will expire in 1 hour for security reasons.
        </div>

        <p>If you didn't request a password reset, please ignore this email or contact support immediately.</p>

        <div class="footer">
            <p>
                © {{ date('Y') }} Clinic Visiting System. All rights reserved.<br>
                This is an automated email, please do not reply directly.
            </p>
        </div>
    </div>
</div>
</body>
</html>
