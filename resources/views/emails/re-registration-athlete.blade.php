<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registration Not Approved</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #e74c3c;">Registration Not Approved</h2>
        
        <p>Dear {{ $athlete->full_name }},</p>
        
        <p>We regret to inform you that your registration with Bihar State Sports Repository was not approved within the required timeframe.</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border-left: 4px solid #e74c3c; margin: 20px 0;">
            <p><strong>Your account has been automatically rejected due to no admin response.</strong></p>
        </div>
        
        <p>However, you can start a new registration process:</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ url('/registration') }}" 
               style="background-color: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Start New Registration
            </a>
        </div>
        
        <p>If you have any questions, please contact our support team.</p>
        
        <p>Best regards,<br>
        Bihar State Sports Repository Team</p>
    </div>
</body>
</html>