<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset Code - Axon Builder</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 40px; color: #333;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
        <tr>
            <td style="padding: 30px;">
                <h2 style="margin-top: 0; color: #005a9e;">Axon Builder - Password Reset Code</h2>
                
                <p>Hi there,</p>

                <p>We received a request to reset your password for your Axon Builder account. Please use the verification code below to continue with the password reset process.</p>

                <p style="font-size: 20px; font-weight: bold; letter-spacing: 2px; color: #005a9e; text-align: center; margin: 30px 0;">
                    {{ $code }}
                </p>

                <p>This code is valid for <strong>3 minutes</strong>. If it expires, you can request a new one from the verification page.</p>

                <p>If you did not request a password reset, please ignore this email. No changes will be made to your account.</p>

                <p style="margin-top: 40px;">Thank you,<br>The Axon Builder Team</p>
            </td>
        </tr>
    </table>
</body>
</html>
