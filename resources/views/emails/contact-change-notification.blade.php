<!DOCTYPE html>
<html>
<head>
    <title>Bihar State Sports Repository Contact Change Notification</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #2c3e50;">Bihar State Sports Repository</h2>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="color: #2c3e50; margin-top: 0;">{{ $type === 'email' ? 'Email Address Changed' : 'Phone Number Changed' }}</h3>
            <p>Dear User,</p>
            <p>Your {{ $type }} has been successfully changed to: <strong>{{ $newValue }}</strong></p>
            
            @if($type === 'email')
                <p>This notification was sent to your previous email address for security purposes.</p>
            @else
                <p>This notification was sent to your previous phone number for security purposes.</p>
            @endif
            
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 15px 0;">
                <strong>⚠️ Security Alert:</strong> If you did not request this change, please contact Bihar State Sports Repository support immediately.
            </div>
        </div>
        
        <div style="text-align: center; color: #666; font-size: 14px;">
            <p>This is an automated security notification from Bihar State Sports Repository.</p>
            <p>&copy; {{ date('Y') }} Bihar State Sports Repository</p>
        </div>
    </div>
</body>
</html>