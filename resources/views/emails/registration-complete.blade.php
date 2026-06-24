<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bihar State Sports Repository Registration Complete</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 0; }
        .header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 30px; text-align: center; }
        .logo { width: 60px; height: 60px; background: #ffd700; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 15px; }
        .content { padding: 30px; }
        .credentials-box { background: #f8f9fa; border: 2px solid #28a745; border-radius: 10px; padding: 20px; margin: 20px 0; text-align: center; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; color: #666; font-size: 14px; }
        .btn { display: inline-block; background: #28a745; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <span style="color: #1e3c72; font-size: 24px;">🥋</span>
            </div>
            <h1 style="margin: 0; font-size: 24px;">Welcome to Bihar State Sports Repository!</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Your registration is now complete</p>
        </div>
        
        <div class="content">
            <h2>Congratulations, {{ $athlete->name }}!</h2>
            
            <p>Your Bihar State Sports Repository athlete registration has been successfully completed. You are now part of Bihar's premier sports community.</p>
            
            <div class="credentials-box">
                <h3 style="color: #28a745; margin-top: 0;">Your Login Credentials</h3>
                <p><strong>Registration ID:</strong> {{ $uniqueId }}</p>
                <p><strong>Email:</strong> {{ $athlete->email }}</p>
                <p><strong>Password:</strong> <code style="background: #e9ecef; padding: 4px 8px; border-radius: 4px;">{{ $password }}</code></p>
                <p style="color: #dc3545; font-size: 14px; margin-top: 15px;">
                    <strong>Important:</strong> Please change your password after first login for security.
                </p>
            </div>
            
            <h3>What's Next?</h3>
            <ul>
                <li>Access your athlete dashboard using the credentials above</li>
                <li>Complete your profile with additional details</li>
                <li>Explore upcoming tournaments and events</li>
                <li>Connect with the sports community</li>
            </ul>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/') }}" class="btn">Access Your Dashboard</a>
            </div>
            
            <h3>Need Help?</h3>
            <p>If you have any questions or need assistance, please contact our support team:</p>
            <ul>
                <li>Email: support@biharsports.in</li>
                <li>Phone: +91 98765 43210</li>
            </ul>
        </div>
        
        <div class="footer">
            <p><strong>Bihar State Sports Repository</strong></p>
            <p>This is an automated email. Please do not reply to this message.</p>
            <p>&copy; {{ date('Y') }} Bihar State Sports Repository. All rights reserved.</p>
        </div>
    </div>
</body>
</html>