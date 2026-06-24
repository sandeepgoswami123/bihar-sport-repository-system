<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pending Approval Reminder</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #d32f2f;">Pending Approval Reminder</h2>
        
        <p>Dear Admin,</p>
        
        <p>This is a reminder that the following athlete registration has been pending approval for 5 days:</p>
        
        <div style="background-color: #f5f5f5; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <strong>Athlete Details:</strong><br>
            Name: {{ $athlete->full_name ?: $athlete->name }}<br>
            Email: {{ $athlete->email }}<br>
            State: {{ $athlete->getStateName() }}<br>
            Submitted: {{ $athlete->submitted_for_approval_at->format('d M Y, h:i A') }}
        </div>
        
        <p>Please review and approve/reject this registration at your earliest convenience.</p>
        
        <p style="margin-top: 30px;">
            Best regards,<br>
            <strong>Bihar State Sports Repository System</strong>
        </p>
    </div>
</body>
</html>