<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bus Ticket</title>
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
                            style="padding:18px; text-align:center; background:#0d6efd; border-bottom:1px solid #0d6efd;">
                            <h2 style="margin:0; font-size:20px; color:#ffffff;">
                                BlueBus
                            </h2>
                            <p style="margin:6px 0 0; font-size:13px; color:#eaf2ff;">
                                Booking Confirmed
                            </p>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:20px; color:#333333; font-size:14px;">

                            <p style="margin:0 0 12px;">
                                Hello <strong>{{ $booking->user->first_name }} {{ $booking->user->last_name }}</strong>,
                            </p>

                            <p style="margin:0 0 16px; color:#555555;">
                                Your booking has been confirmed.
                            </p>

                            <!-- Details -->
                            <table width="100%" cellpadding="4" cellspacing="0">
                                <tr>
                                    <td width="35%" style="color:#777777;">Booking ID</td>
                                    <td><strong>#{{ $booking->id }}</strong></td>
                                </tr>
                                <tr>
                                    <td style="color:#777777;">Bus</td>
                                    <td>{{ $booking->bus->bus_name }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#777777;">Route</td>
                                    <td>{{ $booking->bus->origin }} → {{ $booking->bus->destination }}</td>
                                </tr>
                                <tr>
                                    <td style="color:#777777;">Date</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->date_of_booking)->format('d M Y') }}</td>
                                </tr>
                            </table>

                            <!-- Seats -->
                            <p style="margin:18px 0 6px; font-weight:bold;">
                                Seat Numbers
                            </p>

                            <p style="margin:0; color:#333333;">
                                @foreach ($booking->seats as $seat)
                                    {{ $seat->seat_number }}@if (!$loop->last)
                                        ,
                                    @endif
                                @endforeach
                            </p>

                            <p style="margin-top:14px;">
                                <strong>Total Seats:</strong> {{ $booking->number_of_passengers }}
                            </p>

                            <p style="margin-top:18px; font-size:13px; color:#777777;">
                                Please carry this email or your booking ID while boarding.
                            </p>
                            
                            <!-- QR Code(Sample Taken from the internet) -->
                            <div style="margin-top:12px; text-align:center;">
                                <img src="https://prooftag.net/wp-content/uploads/2021/07/QR-Code.png" alt="QR Code"
                                    width="200" height="200" style="display:block; margin:0 auto;">
                                <p style="font-size:12px; color:#777777; margin-top:6px;">Scan for booking info</p>
                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="padding:14px; text-align:center; font-size:12px; color:#999999; border-top:1px solid #eeeeee;">
                            BlueBus · Have A Safe Journey
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
