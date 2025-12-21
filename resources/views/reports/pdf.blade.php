<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bookings Report</title>

    <!-- NOTE: This file is used for PDF generation (DOMPDF),
         so Bootstrap CSS is not used. Only custom CSS is applied. -->
    
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h3 {
            text-align: center;
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .report-container {
            width: 100%;
        }

        .report-title {
            width: 100%;
            background-color: #0d6efd;
            color: white;
            text-align: center;
            padding: 12px 0;
            margin-bottom: 15px;

        }
    </style>
</head>

<body>

    <div class="report-container">
        <h3 class="report-title">BlueBus Bookings Report</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Bus</th>
                <th>Date</th>
                <th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->user->first_name }} {{ $booking->user->last_name }}</td>
                    <td>{{ $booking->bus->bus_name }}</td>
                    <td>{{ $booking->created_at->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($booking->payment_status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>
