<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Your Bihar State Sports Repository Password</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #007bff; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">Password Reset Request</h1>
            <p style="margin: 5px 0 0 0;">Bihar State Sports Repository</p>
        </div>
        
        <div style="padding: 30px; background: #f8f9fa;">
            <h2 style="color: #007bff;">Hello {{ $user->name }},</h2>
            
            <p>You have requested to reset your password for your Bihar State Sports Repository 
            @if($userType === 'super_admin')
                Super Administrator
            @elseif($userType === 'state_admin')
                State Administrator
            @else
                Athlete
            @endif
            account. Click the button below to reset your password:</p>
            
            @if($userType === 'athlete')
                <div style="background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px; margin: 15px 0;">
                    <p style="margin: 0;"><strong>Note:</strong> After resetting your password, you will be redirected to the <strong>Athlete Login</strong> page at <code>/login</code></p>
                </div>
            @else
                <div style="background: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px; margin: 15px 0;">
                    <p style="margin: 0;"><strong>Note:</strong> After resetting your password, you will be redirected to the <strong>Admin Login</strong> page at <code>/admin/login</code></p>
                </div>
            @endif
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/password/reset/' . $token . '?email=' . urlencode($user->email)) }}" 
                   style="background: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                    Reset Password
                </a>
            </div>
            
            <p>If you're having trouble clicking the button, copy and paste the URL below into your web browser:</p>
            <p style="word-break: break-all; color: #666;">{{ url('/password/reset/' . $token . '?email=' . urlencode($user->email)) }}</p>
            
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <p style="margin: 0;"><strong>Security Notice:</strong> This link will expire in 24 hours. If you didn't request this password reset, please ignore this email.</p>
            </div>
            
            <p>Best regards,<br>Bihar State Sports Repository Team</p>
        </div>
        
        <div style="text-align: center; padding: 20px; color: #666; font-size: 12px;">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>