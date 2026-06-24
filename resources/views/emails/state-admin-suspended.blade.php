<!DOCTYPE html>
<html>
<head>
    <title>Account Suspended</title>
</head>
<body>
    <h2>Account Suspended</h2>
    
    <p>Dear {{ $stateAdmin->name }},</p>
    
    <p>Your State Admin account has been suspended by the Super Admin.</p>
    
    <p><strong>Reason:</strong> {{ $reason }}</p>
    
    <p>Please contact the Super Admin for more information.</p>
    
    <p>Best regards,<br>Bihar State Sports Repository Team</p>
</body>
</html>