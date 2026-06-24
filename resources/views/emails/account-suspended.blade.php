<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Account Suspended</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #ffc107;">Account Suspended</h2>
        
        <p>Dear {{ $athlete->name }},</p>
        
        <p>Your Bihar State Sports Repository account has been <strong>suspended</strong>.</p>
        
        <div style="background-color: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #ffc107;">
            <strong>Reason:</strong> {{ $reason }}
        </div>
        
        <p>While your account is suspended:</p>
        <ul>
            <li>You can still log in to your account</li>
            <li>You can view your profile and information</li>
            <li>You cannot perform any actions or make changes</li>
        </ul>
        
        <p>Please contact the administration if you have any questions or wish to appeal this suspension.</p>
        
        <hr style="margin: 30px 0;">
        <p style="font-size: 12px; color: #666;">
            This is an automated message from Bihar State Sports Repository.
        </p>
    </div>
</body>
</html>