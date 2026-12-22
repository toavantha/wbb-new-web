<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your WBB CMS Password</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:Arial,Helvetica,sans-serif; color:#333333;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:35px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%; max-width:600px; background-color:#ffffff; border-radius:10px; overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:30px 25px 20px;">
                            <img src="{{ $logoUrl }}" alt="WBB Logo" style="display:block; max-width:190px; width:100%; height:auto; border:0;">
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:15px 30px 10px;">
                            <h1 style="margin:0; color:#183b63; font-size:25px; font-weight:700;">Reset your CMS password</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:15px 35px 10px; font-size:15px; line-height:1.7; color:#555555;">
                            <p style="margin:0 0 15px;">Hello {{ $user->name }},</p>
                            <p style="margin:0 0 15px;">We received a request to reset the password for your Welfare Benefits Board CMS account. This link expires in {{ $expireMinutes }} minutes.</p>
                            <p style="margin:0;">If you did not request this, you can ignore this email. Your password will stay the same.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:20px 25px 25px;">
                            <a href="{{ $resetUrl }}" style="display:inline-block; background-color:#183b63; color:#ffffff; text-decoration:none; padding:14px 32px; border-radius:6px; font-size:15px; font-weight:bold;">Choose a new password</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 35px; background-color:#f8fafc; font-size:12px; line-height:1.6; color:#777777;">
                            <p style="margin:0 0 10px;">If the button does not work, copy and paste this link into your browser:</p>
                            <a href="{{ $resetUrl }}" style="color:#183b63; word-break:break-all;">{{ $resetUrl }}</a>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:22px 25px; background-color:#183b63; color:#ffffff; font-size:12px; line-height:1.6;">
                            <p style="margin:0 0 5px;"><strong>WBB Official Web CMS</strong></p>
                            <p style="margin:0;">© {{ date('Y') }} WBB. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
