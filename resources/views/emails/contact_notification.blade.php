<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Submission - Axon Builder</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f2f4f6; margin: 0; padding: 40px;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
        <tr>
            <td style="padding: 30px;">
                <h2 style="margin-top: 0; color: #005a9e;">📩 New Contact Form Submission</h2>

                <p style="margin-bottom: 30px;">You’ve received a new message from your website contact form.</p>

                <table cellpadding="8" cellspacing="0" width="100%" style="font-size: 15px;">
                    <tr>
                        <td width="30%" style="font-weight: bold; color: #333;">👤 Name:</td>
                        <td style="color: #555;">{{ $contact->fullname }}</td>
                    </tr>
                    <tr>
                        <td width="30%" style="font-weight: bold; color: #333;">📧 Email:</td>
                        <td style="color: #555;">{{ $contact->email }}</td>
                    </tr>
                    <tr>
                        <td width="30%" style="font-weight: bold; color: #333;">📞 Phone:</td>
                        <td style="color: #555;">{{ $contact->phone }}</td>
                    </tr>
                </table>

                <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">

                <h4 style="margin-bottom: 10px; color: #333;">💬 Message:</h4>
                <p style="white-space: pre-wrap; color: #444;">{{ $contact->message }}</p>

                <div style="margin-top: 40px; text-align: center;">
                    <a href="{{ config('app.url') }}" style="display: inline-block; background-color: #005a9e; color: #fff; padding: 12px 24px; border-radius: 6px; text-decoration: none; font-weight: bold;">
                        Visit Axon Builder
                    </a>
                </div>

                <p style="margin-top: 50px; font-size: 13px; color: #999;">This message was sent from your website contact form.</p>
            </td>
        </tr>
    </table>
</body>
</html>
