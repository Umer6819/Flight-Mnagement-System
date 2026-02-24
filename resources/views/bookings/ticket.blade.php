<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Ticket - Booking #{{ strtoupper(substr(md5($booking->id),0,8)) }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color:#222; padding:20px; }
        .header { text-align:center; margin-bottom:20px; }
        .section { border:1px solid #ddd; padding:12px; margin-bottom:12px; border-radius:6px; }
        .label { font-weight:700; color:#555; width:140px; display:inline-block; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:8px; border-bottom:1px solid #eee; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Flight Ticket</h1>
        <div>Booking Reference: <strong>{{ strtoupper(substr(md5($booking->id),0,8)) }}</strong></div>
        <div>Booking Date: {{ $booking->created_at->format('M d, Y - h:i A') }}</div>
    </div>

    <div class="section">
        <div><span class="label">Flight Number:</span> {{ $booking->flight->flight_number ?? 'N/A' }}</div>
        <div><span class="label">Route:</span> {{ $booking->flight->origin ?? 'N/A' }} → {{ $booking->flight->destination ?? 'N/A' }}</div>
        <div><span class="label">Departure:</span> {{ isset($booking->flight) && $booking->flight->departure_time ? $booking->flight->departure_time->format('M d, Y - h:i A') : 'N/A' }}</div>
        <div><span class="label">Airplane:</span> {{ $booking->flight->airplane->model ?? 'N/A' }}</div>
    </div>

    <div class="section">
        <h3>Passengers</h3>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Passport</th>
                    <th>Seat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($passengers as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->passport_number }}</td>
                        <td>{{ $p->seat_label ?? 'Unassigned' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="text-align:center; margin-top:20px; font-size:0.9rem; color:#666;">
        Please present this ticket at the gate. This is an electronic ticket.
    </div>
</body>
</html>
