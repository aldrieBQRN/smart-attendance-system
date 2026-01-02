<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7fa; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .header { background-color: #0f172a; padding: 40px 20px; text-align: center; color: #ffffff; }
        .content { padding: 40px 30px; line-height: 1.6; color: #334155; }
        .credentials-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 25px; margin: 25px 0; }
        .btn { display: inline-block; padding: 14px 28px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 8px; font-weight: 600; text-align: center; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #94a3b8; border-top: 1px solid #f1f5f9; }
        .code-text { font-family: 'Courier New', monospace; font-weight: bold; color: #1e293b; background: #e2e8f0; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin:0; font-size: 24px;">Welcome to the Team, {{ $employee->first_name }}!</h1>
        </div>

        <div class="content">
            <p>Hello,</p>
            <p>Your employee profile has been officially created in our HR system. You can now access the <strong>Employee Self-Service (ESS) Portal</strong> to download your Digital ID, view your attendance, and manage your profile.</p>

            <div class="credentials-box">
                <h3 style="margin-top:0; color: #0f172a;">Your Login Credentials</h3>
                <table width="100%" cellspacing="0" cellpadding="5">
                    <tr>
                        <td width="100" style="color: #64748b;">Portal URL:</td>
                        <td><a href="{{ route('portal.login') }}" style="color: #2563eb;">Click Here to Login</a></td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Email:</td>
                        <td style="font-weight: 600;">{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Password:</td>
                        <td><span class="code-text">{{ $password }}</span></td>
                    </tr>
                </table>
            </div>

            <p style="text-align: center; margin-top: 30px;">
                <a href="{{ route('portal.login') }}" class="btn">Login to Your Portal</a>
            </p>

            <p style="font-size: 13px; color: #64748b; margin-top: 30px;">
                <em>Note: This is a temporary password. You will be asked to update your password once you log in for the first time.</em>
            </p>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} HRMS Corp. Internal Employee Notification.
        </div>
    </div>
</body>
</html>