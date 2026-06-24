<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Athlete Approved</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 8px 8px; }
        .success-icon { font-size: 48px; color: #28a745; text-align: center; margin-bottom: 20px; }
        .btn { display: inline-block; background: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .info-box { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
        .footer { text-align: center; margin-top: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Athlete Approved</h1>
            <p>Bihar State Sports Repository</p>
        </div>
        
        <div class="content">
            <div class="success-icon">🎉</div>
            
            <h2>Athlete Successfully Approved</h2>
            
            <p>An athlete has been successfully approved and their credentials have been generated.</p>
            
            <div class="info-box">
                <h3>Approved Athlete Details:</h3>
                <p><strong>Name:</strong> {{ $athleteName }}</p>
                <p><strong>Email:</strong> {{ $athleteEmail }}</p>
                <p><strong>Unique ID:</strong> {{ $uniqueId ?: 'Generated' }}</p>
                <p><strong>State:</strong> {{ $stateName }}</p>
                <p><strong>Approved On:</strong> {{ $approvedAt ? $approvedAt->format('M d, Y H:i') : 'Just now' }}</p>
            </div>
            
            <p>The athlete has been notified via email and can now access their dashboard with their login credentials.</p>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $adminUrl }}" class="btn">View Athlete Profile</a>
            </div>
            
            <p>This is a confirmation that the approval process has been completed successfully.</p>
            
            <p>Best regards,<br>
            <strong>Bihar State Sports Repository System</strong></p>
        </div>
        
        <div class="footer">
            <p>This is an automated notification from Bihar State Sports Repository.</p>
            <p>Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>