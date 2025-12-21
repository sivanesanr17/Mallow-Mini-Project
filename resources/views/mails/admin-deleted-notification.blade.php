<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bus Deleted</title>
</head>

<body style="margin:0; padding:0; background:#f4f4f4; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:20px 0;">
        <tr>
            <td align="center">

                <table width="520" cellpadding="0" cellspacing="0"
                    style="background:#ffffff; border-radius:8px; border:1px solid #eaeaea;">

                    <!-- Header -->
                    <tr>
                        <td style="padding:16px; text-align:center; background:#dc3545; color:#ffffff;">
                            <h2 style="margin:0; font-size:18px;">Bus Deleted</h2>
                            <p style="margin:4px 0 0; font-size:13px; opacity:0.9;">
                                Bus Name: {{ $bus->bus_name }} | Route: {{ $bus->origin }} → {{ $bus->destination }}
                            </p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:20px; font-size:14px; color:#333333;">

                            <p>The following bookings were associated with this bus:</p>

                            @foreach ($bus->bookings as $booking)
                                <hr style="border:none; border-top:1px solid #eeeeee; margin:16px 0;">

                                <!-- User -->
                                <p style="margin:0 0 6px;">
                                    <strong>User:</strong><br>
                                    {{ $booking->user->first_name }} {{ $booking->user->last_name }}<br>
                                    <span style="color:#777;">{{ $booking->user->email }}</span>
                                </p>

                                <!-- Seats -->
                                <p style="margin:0 0 6px; font-weight:bold;">
                                    Seat Details:
                                </p>
                                <p style="margin:0; color:#555;">
                                    @foreach ($booking->seats as $seat)
                                        {{ $seat->seat_number }}
                                        @if (!$loop->last)
                                        , 
                                        @endif
                                    @endforeach
                                </p>

                                <!-- Summary -->
                                <p style="margin:0 0 6px;">
                                    <strong>Total Passengers:</strong> {{ $booking->number_of_passengers }}
                                </p>
                                <p style="margin:0;">
                                    <strong>Payment Status:</strong> {{ ucfirst($booking->payment_status) }}
                                </p>
                            @endforeach

                            <p style="margin-top:16px; font-size:13px; color:#777;">
                                Please take necessary actions for these bookings in the admin panel.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:12px; text-align:center; font-size:12px; color:#999; border-top:1px solid #eee;">
                            BlueBus · Admin Notification
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
