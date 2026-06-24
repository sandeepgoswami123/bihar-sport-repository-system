<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Account {{ ucfirst($action) }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: {{ $action === 'enabled' ? '#28a745' : '#dc3545' }};">
            Account {{ ucfirst($action) }}
        </h2>
        
        <p>Dear {{ $athlete->name }},</p>
        
        <p>Your Bihar State Sports Repository account has been <strong>{{ $action }}</strong>.</p>
        
        <div style="background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">
            <strong>Reason:</strong> {{ $reason }}
        </div>
        
        @if($action === 'enabled')
            <p>You can now log in to your account and access all features.</p>
        @else
            <p>You will not be able to log in to your account until it is enabled again.</p>
        @endif
        
        <p>If you have any questions, please contact the administration.</p>
        
        <hr style="margin: 30px 0;">
        <p style="font-size: 12px; color: #666;">
            This is an automated message from Bihar State Sports Repository.
        </p>
    </div>
</body>
</html>