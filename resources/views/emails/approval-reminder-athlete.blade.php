<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registration Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #1976d2;">Registration Status Update</h2>
        
        <p>Dear {{ $athlete->full_name ?: $athlete->name }},</p>
        
        <p>Your Bihar State Sports Repository registration is still under review. We have sent a reminder to the administrators to expedite the approval process.</p>
        
        <div style="background-color: #e3f2fd; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <strong>Registration Details:</strong><br>
            Submitted: {{ $athlete->submitted_for_approval_at->format('d M Y, h:i A') }}<br>
            Status: Pending Admin Approval<br>
            Expected Response: Within 2-3 business days
        </div>
        
        <p>Thank you for your patience. You will receive an email notification once your registration is approved.</p>
        
        <p style="margin-top: 30px;">
            Best regards,<br>
            <strong>Bihar State Sports Repository Team</strong>
        </p>
    </div>
</body>
</html>