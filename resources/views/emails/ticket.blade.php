<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Ticket</title>
</head>
<body>
    <p>Dear {{ $booking->user->name ?? 'Customer' }},</p>
    <p>Your booking <strong>#{{ strtoupper(substr(md5($booking->id),0,8)) }}</strong> has been approved. Attached is your ticket.</p>
    <p>Flight: {{ $booking->flight->flight_number ?? 'N/A' }}<br>
    Route: {{ $booking->flight->origin ?? 'N/A' }} → {{ $booking->flight->destination ?? 'N/A' }}<br>
    Departure: {{ isset($booking->flight) && $booking->flight->departure_time ? $booking->flight->departure_time->format('M d, Y - h:i A') : 'N/A' }}</p>

    <p>Safe travels,<br>FlightMgmt Team</p>
</body>
</html>
