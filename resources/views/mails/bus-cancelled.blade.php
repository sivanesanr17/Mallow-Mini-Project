<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bus Cancellation</title>
</head>

<body style="margin:0; padding:0; background:#f2f2f2; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:16px 0;">
        <tr>
            <td align="center">

                <table width="520" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:8px; border:1px solid #e5e5e5;">

                    <!-- Header -->
                    <tr>
                        <td
                            style="padding:18px; text-align:center; background:#dc3545; border-bottom:1px solid #dc3545;">
                            <h2 style="margin:0; font-size:20px; color:#ffffff;">
                                BlueBus
                            </h2>
                            <p style="margin:6px 0 0; font-size:13px; color:#fdeaea;">
                                Bus Cancellation Notice
                            </p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:20px; color:#333333; font-size:14px;">

                            <p style="margin:0 0 12px;">
                                Hello <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>,
                            </p>

                            <p style="margin:0 0 16px; color:#555555;">
                                Unfortunately, your booked bus has been cancelled.
                            </p>

                            <!-- Details -->
                            <table width="100%" cellpadding="4" cellspacing="0">
                                <tr>
                                    <td width="35%" style="color:#777777;">Bus</td>
                                    <td>{{ $bus->bus_name }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#777777;">Route</td>
                                    <td>{{ $bus->origin }} → {{ $bus->destination }}</td>
                                </tr>
                            </table>

                            <p style="margin-top:16px; color:#555555;">
                                Any amount paid for this booking will be refunded automatically
                                as per our refund policy.
                            </p>

                            <p style="margin-top:14px; color:#555555;">
                                There are other alternative buses available for this route.
                                Please visit our website to explore and book another suitable bus.
                            </p>

                            <p style="margin-top:18px; font-size:13px; color:#777777;">
                                We sincerely apologize for the inconvenience caused.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="padding:14px; text-align:center; font-size:12px; color:#999999; border-top:1px solid #eeeeee;">
                            BlueBus · Thank you for your understanding
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
