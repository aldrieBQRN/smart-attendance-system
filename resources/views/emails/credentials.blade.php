<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; padding: 40px; border: 1px solid #e1e1e1; border-radius: 8px; }
        .header { text-align: center; border-bottom: 2px solid #f4f4f4; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { color: #2563eb; margin: 0; font-size: 24px; }
        .credential-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 20px; margin: 25px 0; }
        .label { font-size: 12px; color: #64748b; text-transform: uppercase; font-weight: bold; margin-bottom: 5px; }
        .value { font-family: 'Courier New', Courier, monospace; font-size: 16px; font-weight: bold; color: #1e293b; }
        .button { display: inline-block; padding: 14px 30px; background-color: #2563eb; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: bold; margin-top: 20px; }
        .footer { margin-top: 30px; font-size: 12px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to the Team!</h1>
        </div>

        <p>Hello <strong>{{ $name }}</strong>,</p>
        <p>Your HRMS portal account has been successfully created. You can now access your employee dashboard to view your profile, manage leave requests, and more.</p>

        <div class="credential-box">
            <div style="margin-bottom: 15px;">
                <div class="label">Email Address</div>
                <div class="value">{{ $email }}</div>
            </div>
            <div>
                <div class="label">Temporary Password</div>
                <div class="value">{{ $password }}</div>
            </div>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/admin/login') }}" class="button">Log In to Portal</a>
        </div>

        <p style="margin-top: 30px; font-size: 14px; color: #475569;">
            <em>Note: For security reasons, please change your password immediately after your first login.</em>
        </p>

        <div class="footer">
            &copy; {{ date('Y') }} HRMS Corp. All rights reserved.<br>
            This is an automated message, please do not reply.
        </div>
    </div>
</body>
</html>