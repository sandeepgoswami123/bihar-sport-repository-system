<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to Bihar Sports - Academy Credentials</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #007bff; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">Welcome to Bihar Sports</h1>
            <p style="margin: 5px 0 0 0;">Eklavya Portal - Academy Management System</p>
        </div>
        
        <div style="padding: 30px; background: #f8f9fa;">
            <h2 style="color: #007bff;">Hello {{ $academy->name }},</h2>
            
            <p>Welcome to the Bihar Sports Eklavya Portal! Your Academy account has been successfully created.</p>
            
            <div style="background: white; padding: 20px; border-radius: 5px; margin: 20px 0;">
                <h3 style="color: #28a745; margin-top: 0;">Your Login Credentials</h3>
                <p><strong>Academy ID:</strong> {{ $academy->unique_id }}</p>
                <p><strong>Email:</strong> {{ $academy->email }}</p>
                <p><strong>Password:</strong> {{ $password }}</p>
                <p><strong>State:</strong> {{ $academy->state->name ?? 'N/A' }}</p>
                <p><strong>District:</strong> {{ $academy->district }}</p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/academy/login') }}" style="background: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                    Login to Academy Dashboard
                </a>
            </div>
            
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <p style="margin: 0;"><strong>Important:</strong> Please change your password after your first login for security purposes.</p>
            </div>
            
            <p>You can now access your academy dashboard to manage your academy profile and activities.</p>
            
            <p>If you have any questions or need assistance, please contact the system administrator.</p>
            
            <p>Best regards,<br>Bihar Sports Team</p>
        </div>
        
        <div style="text-align: center; padding: 20px; color: #666; font-size: 12px;">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>