<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; background:#ffffff; border-radius:8px; overflow:hidden;">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background:#2887ff; padding:20px; text-align:center;">
                            <h2 style="margin:0; color:#ffffff;">Password Reset</h2>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px;">
                            <h3 style="margin-top:0; color:#333333;">Hello {{ $user->first_name }} {{ $user->last_name }},</h3>

                            <p style="color:#555555; line-height:1.6;">
                                We received a request to reset your account password.
                                Click the button below to continue.
                            </p>

                            <div style="text-align:center; margin:30px 0;">
                                <a href="{{ url('password/reset', $token) }}"
                                   style="
                                   display:inline-block;
                                   padding:14px 30px;
                                   background:#2887ff;
                                   color:#ffffff;
                                   text-decoration:none;
                                   border-radius:5px;
                                   font-weight:bold;
                                   ">
                                   Reset Password
                                </a>
                            </div>

                            <p style="color:#777777; font-size:14px; line-height:1.5;">
                                If you did not request a password reset, no action is required.
                                This link will expire for security reasons.
                            </p>

                            <p style="color:#777777; font-size:14px;">
                                Regards,<br>
                                <strong>BlueBus</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f1f1; padding:15px; text-align:center; font-size:12px; color:#999999;">
                            © {{ date('Y') }} Mallow Technologies. All rights reserved.
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
