<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
</head>

<body style="margin:0; padding:0; background:#f4f4f4; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:20px 0;">
        <tr>
            <td align="center">

                <table width="520" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:8px; border:1px solid #eaeaea;">

                    <!-- Header -->
                    <tr>
                        <td style="padding:16px; text-align:center; background:#0d6efd; color:#ffffff;">
                            <h2 style="margin:0; font-size:18px;">Password Reset</h2>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:20px; font-size:14px; color:#333333;">

                            <p style="margin:0 0 12px;">
                                Hello <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>,
                            </p>

                            <p style="margin:0 0 16px; color:#555;">
                                We received a request to reset your password.
                                Click the button below to continue.
                            </p>

                            <!-- Button -->
                            <div style="text-align:center; margin:24px 0;">
                                <a href="{{ url('password/reset', $token) }}"
                                    style="
                               display:inline-block;
                               padding:12px 28px;
                               background:#0d6efd;
                               color:#ffffff;
                               text-decoration:none;
                               border-radius:6px;
                               font-weight:bold;
                               font-size:14px;
                               ">
                                    Reset Password
                                </a>
                            </div>

                            <p style="margin:0 0 12px; font-size:13px; color:#777;">
                                If you didn’t request a password reset, you can safely ignore this email.
                            </p>

                            <p style="margin:0; font-size:13px; color:#777;">
                                Regards,<br>
                                <strong>BlueBus</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="padding:12px; text-align:center; font-size:12px; color:#999; border-top:1px solid #eee;">
                            © {{ date('Y') }} BlueBus. All rights reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
