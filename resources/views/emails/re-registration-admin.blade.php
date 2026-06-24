<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registration Auto-Rejected</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #e74c3c;">Registration Auto-Rejected</h2>
        
        <p>Dear Admin,</p>
        
        <p>The following athlete registration has been automatically rejected due to no admin response within the required timeframe:</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 5px; margin: 20px 0;">
            <p><strong>Athlete Details:</strong></p>
            <ul style="margin: 10px 0;">
                <li><strong>Name:</strong> {{ $athlete->full_name }}</li>
                <li><strong>Email:</strong> {{ $athlete->email }}</li>
                <li><strong>Phone:</strong> {{ $athlete->formatted_phone }}</li>
                <li><strong>State:</strong> {{ $athlete->getStateName() }}</li>
                <li><strong>Submitted:</strong> {{ $athlete->submitted_for_approval_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A T') }}</li>
            </ul>
        </div>
        
        <p>The athlete has been notified and can start a new registration process.</p>
        
        <p>Best regards,<br>
        Bihar State Sports Repository System</p>
    </div>
</body>
</html>