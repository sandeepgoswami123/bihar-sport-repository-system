<!DOCTYPE html>
<html>
<head>
    <title>Bihar State Sports Repository Registration Complete</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #2c3e50;">Bihar State Sports Repository</h2>
        </div>
        
        <div style="background: #d4edda; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
            <h3 style="color: #155724; margin-top: 0;">🎉 Registration Complete!</h3>
            <p>Congratulations! Your Bihar State Sports Repository registration has been successfully completed and approved.</p>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
            <h3 style="color: #2c3e50; margin-top: 0;">Your Login Credentials</h3>
            
            <div style="margin: 15px 0;">
                <strong>Registration ID:</strong>
                <div style="background: #e3f2fd; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 16px; margin-top: 5px;">
                    {{ $registrationId }}
                </div>
            </div>
            
            <div style="margin: 15px 0;">
                <strong>Password:</strong>
                <div style="background: #e3f2fd; padding: 10px; border-radius: 4px; font-family: monospace; font-size: 16px; margin-top: 5px;">
                    {{ $password }}
                </div>
            </div>
            
            <div style="background: #fff3cd; padding: 15px; border-radius: 4px; margin-top: 20px; border-left: 4px solid #ffc107;">
                <strong>⚠️ Important Security Notice:</strong>
                <ul style="margin: 10px 0;">
                    <li>Please change your password after first login</li>
                    <li>Keep your credentials secure and confidential</li>
                    <li>Do not share your login details with anyone</li>
                </ul>
            </div>
        </div>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ config('app.url') }}/login" style="background: #007bff; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;">
                Login to Your Account
            </a>
        </div>
        
        <div style="text-align: center; color: #666; font-size: 14px;">
            <p>Welcome to the Bihar State Sports Repository!</p>
            <p>&copy; {{ date('Y') }} Bihar State Sports Repository</p>
        </div>
    </div>
</body>
</html>