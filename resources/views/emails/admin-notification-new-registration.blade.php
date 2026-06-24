<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Registration Pending Approval</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
        .alert-icon { font-size: 48px; color: #ffc107; text-align: center; margin-bottom: 20px; }
        .btn { display: inline-block; background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .info-box { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #ffc107; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔔 New Registration Alert</h1>
            <p>Bihar Sports Repository</p>
        </div>
        
        <div class="content">
            <div class="alert-icon">⏳</div>
            
            <h2>New Athlete Registration Pending Approval</h2>
            
            <p>A new athlete has completed their registration and is awaiting admin approval.</p>
            
            <div class="info-box">
                <h3>Athlete Details:</h3>
                <p><strong>Name:</strong> {{ $athleteName }}</p>
                <p><strong>Email:</strong> {{ $athleteEmail }}</p>
                <p><strong>Phone:</strong> {{ $athletePhone ?: 'Not provided' }}</p>
                <p><strong>State:</strong> {{ $stateName }}</p>
                <p><strong>Submitted On:</strong> {{ $submittedAt ? $submittedAt->format('M d, Y H:i') : 'Just now' }}</p>
            </div>
            
            <p>Please review the athlete's profile and KYC documents to approve or reject their registration.</p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $adminUrl }}" class="btn">Review Registration</a>
            </div>
            
            <h3>Next Steps:</h3>
            <ul>
                <li>Review athlete's profile information</li>
                <li>Verify KYC documents and status</li>
                <li>Check additional uploaded documents</li>
                <li>Approve or reject the registration</li>
            </ul>
            
            <p>Timely processing of registrations helps maintain a smooth experience for our athletes.</p>
            
            <p>Best regards,<br>
            <strong>Bihar Sports System</strong></p>
        </div>
        
        <div class="footer">
            <p>This is an automated notification from Bihar Sports Repository.</p>
            <p>Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>