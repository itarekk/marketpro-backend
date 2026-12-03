<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $purpose }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
            color: #2c3e50;
        }
        .email-wrapper {
            width: 100%;
            padding: 40px 0;
            background-color: #f5f7fa;
        }
        .email-card {
            max-width: 500px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef2f5;
        }
        .email-header {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .email-body {
            padding: 40px 30px;
            text-align: center;
        }
        .email-body p {
            font-size: 16px;
            line-height: 1.6;
            color: #7f8c8d;
            margin-bottom: 30px;
        }
        .otp-code {
            display: inline-block;
            font-size: 36px;
            font-weight: 800;
            color: #e74c3c;
            background-color: #fdf2f2;
            padding: 12px 30px;
            border-radius: 12px;
            letter-spacing: 6px;
            border: 2px dashed #f9d8d6;
            margin: 10px 0 30px 0;
        }
        .email-footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #bdc3c7;
            background-color: #fafbfc;
            border-top: 1px solid #f1f2f6;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-card">
            <div class="email-header">
                <h1>Market Pro</h1>
            </div>
            <div class="email-body">
                <p>Hello,</p>
                <p>You are receiving this email because a request was made for <strong>{{ $purpose }}</strong> on your account.</p>
                <p>Please use the following 6-digit verification code to complete the process:</p>
                <div class="otp-code">{{ $otpCode }}</div>
                <p>This code will expire in 15 minutes. If you did not make this request, you can safely ignore this email.</p>
            </div>
            <div class="email-footer">
                &copy; {{ date('Y') }} Market Pro. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
