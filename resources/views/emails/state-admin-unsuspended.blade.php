<!DOCTYPE html>
<html>
<head>
    <title>Account Reactivated</title>
</head>
<body>
    <h2>Account Reactivated</h2>
    
    <p>Dear {{ $stateAdmin->name }},</p>
    
    <p>Your State Admin account has been reactivated by the Super Admin.</p>
    
    <p><strong>Reason:</strong> {{ $reason }}</p>
    
    <p>You can now access your account normally.</p>
    
    <p>Best regards,<br>Bihar State Sports Repository Team</p>
</body>
</html>