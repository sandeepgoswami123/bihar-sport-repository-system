<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bihar State Sports Repository Registration Application Rejected</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #dc3545; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">Registration Application Rejected</h1>
            <p style="margin: 5px 0 0 0;">Bihar State Sports Repository</p>
        </div>
        
        <div style="padding: 30px; background: #f8f9fa;">
            <h2 style="color: #dc3545;">Hello {{ $athlete->name }},</h2>
            
            <p>We regret to inform you that your registration application for Bihar State Sports Repository has been rejected by our admin team.</p>
            
            <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0;">
                <p style="margin: 0;"><strong>Good News:</strong> You can re-register with the correct information and submit your application again.</p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ url('/registration') }}" style="background: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; display: inline-block;">
                    Start New Registration
                </a>
            </div>
            
            <p><strong>What to do next:</strong></p>
            <ul>
                <li>Review your information carefully</li>
                <li>Ensure all documents are clear and valid</li>
                <li>Complete the registration process with accurate details</li>
                <li>Submit for approval again</li>
            </ul>
            
            <p>If you have any questions or need assistance, please contact the system administrator.</p>
            
            <p>Best regards,<br>Bihar State Sports Repository Team</p>
        </div>
        
        <div style="text-align: center; padding: 20px; color: #666; font-size: 12px;">
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>