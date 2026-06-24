<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
        .success-icon { font-size: 48px; color: #28a745; text-align: center; margin-bottom: 20px; }
        .btn { display: inline-block; background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .info-box { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #007bff; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Registration Approved!</h1>
            <p>Bihar State Sports Repository</p>
        </div>
        
        <div class="content">
            <div class="success-icon">✅</div>
            
            <h2>Congratulations {{ $athleteName }}!</h2>
            
            <p>We are pleased to inform you that your registration with the Bihar State Sports Repository has been <strong>approved</strong>.</p>
            
            <div class="info-box">
                <h3>Your Registration Details:</h3>
                <p><strong>Name:</strong> {{ $athleteName }}</p>
                <p><strong>Email:</strong> {{ $athleteEmail }}</p>
                @if($hasCredentials && $uniqueId)
                <p><strong>Unique ID:</strong> {{ $uniqueId }}</p>
                @endif
                <p><strong>Approved On:</strong> {{ $approvedAt ? $approvedAt->format('M d, Y H:i') : 'Just now' }}</p>
            </div>
            
            @if($hasCredentials && $uniqueId)
            <div class="info-box" style="background: #e8f5e8; border-left-color: #28a745;">
                <h3>🔑 Your Login Credentials</h3>
                <p><strong>Registration ID:</strong> {{ $uniqueId }}</p>
                <p style="color: #666; font-size: 14px; margin-top: 10px;">Your password has been sent separately via email for security purposes.</p>
            </div>
            @endif
            
            <p>You can now access your athlete dashboard and enjoy all the benefits of being a registered Bihar State Sports Repository member.</p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $loginUrl }}" class="btn">Login to Your Dashboard</a>
            </div>
            
            <h3>What's Next?</h3>
            <ul>
                <li>Complete your profile with additional information</li>
                <li>Upload any additional documents if required</li>
                <li>Stay updated with Bihar State Sports Repository events and competitions</li>
                <li>Connect with other athletes in your region</li>
            </ul>
            
            <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
            
            <p>Welcome to the Bihar State Sports Repository family!</p>
            
            <p>Best regards,<br>
            <strong>Bihar State Sports Repository Administration Team</strong></p>
        </div>
        
        <div class="footer">
            <p>This is an automated message from Bihar State Sports Repository.</p>
            <p>Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>