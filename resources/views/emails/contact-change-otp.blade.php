<!DOCTYPE html>
<html>
<head>
    <title>Bihar State Sports Repository Contact Change OTP</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #2c3e50;">Bihar State Sports Repository</h2>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="color: #2c3e50; margin-top: 0;">{{ $type === 'email' ? 'Email Change' : 'Phone Change' }} Verification</h3>
            <p>Dear User,</p>
            <p>Your OTP for {{ $type }} change verification is:</p>
            
            <div style="text-align: center; margin: 20px 0;">
                <span style="font-size: 32px; font-weight: bold; color: #007bff; background: #e3f2fd; padding: 15px 30px; border-radius: 8px; letter-spacing: 5px;">{{ $otp }}</span>
            </div>
            
            <p><strong>Important:</strong></p>
            <ul>
                <li>This OTP is valid for 10 minutes only</li>
                <li>Do not share this OTP with anyone</li>
                <li>Use this OTP to complete your {{ $type }} change</li>
            </ul>
        </div>
        
        <div style="text-align: center; color: #666; font-size: 14px;">
            <p>If you didn't request this change, please ignore this email and contact support.</p>
            <p>&copy; {{ date('Y') }} Bihar State Sports Repository</p>
        </div>
    </div>
</body>
</html>