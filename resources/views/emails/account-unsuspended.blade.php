<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Account Unsuspended</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #28a745;">Account Unsuspended</h2>
        
        <p>Dear {{ $athlete->name }},</p>
        
        <p>Good news! Your Bihar State Sports Repository account has been <strong>unsuspended</strong>.</p>
        
        <div style="background-color: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #28a745;">
            <strong>Reason:</strong> {{ $reason }}
        </div>
        
        <p>You can now:</p>
        <ul>
            <li>Log in to your account</li>
            <li>Access all features and functions</li>
            <li>Make changes to your profile</li>
            <li>Perform all actions as normal</li>
        </ul>
        
        <p>Thank you for your patience during the suspension period.</p>
        
        <hr style="margin: 30px 0;">
        <p style="font-size: 12px; color: #666;">
            This is an automated message from Bihar State Sports Repository.
        </p>
    </div>
</body>
</html>