<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Operator Dashboard</title>
    <style>
        body{font-family: Arial, Helvetica, sans-serif;background:#f3f4f6;padding:20px}
        .container{max-width:1100px;margin:0 auto}
        .card{background:#fff;padding:16px;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.06);margin-bottom:16px}
        .flex{display:flex;gap:12px;align-items:center}
        .btn{padding:8px 12px;border-radius:6px;border:none;cursor:pointer}
        .btn-primary{background:#4f46e5;color:#fff}
        .btn-danger{background:#ef4444;color:#fff}
        .select{padding:8px;border-radius:6px;border:1px solid #ddd}
        .passenger-row{display:flex;justify-content:space-between;align-items:center;padding:8px;border-bottom:1px solid #f0f0f0}
        .passenger-left{display:flex;gap:10px;align-items:center}
        .small{font-size:0.85rem;color:#6b7280}
    </style>
</head>
<body>
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
            <h1 style="margin:0">Operator Dashboard</h1>
            <div>
                <form method="POST" action="{{ route('logout') }}" style="display:inline-block">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div style="margin:12px 0;padding:10px;background:#ecfdf5;border:1px solid #bbf7d0;color:#065f46;border-radius:6px">{{ session('success') }}</div>
        @endif

        @foreach($flights as $flight)
            <div class="card">
                <div class="flex" style="justify-content:space-between">
                    <div>
                        <div style="font-weight:700">Flight: {{ $flight->flight_number }} — {{ $flight->origin }} → {{ $flight->destination }}</div>
                        <div class="small">Departure: {{ $flight->departure_time->format('M d, Y h:i A') }} &middot; Status: <strong>{{ $flight->status }}</strong></div>
                    </div>
                    <div class="flex">
                        <form method="POST" action="{{ route('operator.flight.updateStatus', $flight->id) }}">
                            @csrf
                            <select name="status" class="select">
                                <option value="scheduled" {{ $flight->status=='scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="delayed" {{ $flight->status=='delayed' ? 'selected' : '' }}>Delayed</option>
                                <option value="canceled" {{ in_array($flight->status,['canceled','cancelled']) ? 'selected' : '' }}>Canceled</option>
                                <option value="departed" {{ $flight->status=='departed' ? 'selected' : '' }}>Departed</option>
                                <option value="arrived" {{ $flight->status=='arrived' ? 'selected' : '' }}>Arrived</option>
                            </select>
                            <button class="btn btn-primary" type="submit">Update</button>
                        </form>
                    </div>
                </div>

                <div style="margin-top:12px">
                    <h3 style="margin-bottom:8px">Passengers</h3>
                    @foreach($flight->bookings as $booking)
                        @foreach($booking->passengers as $passenger)
                            <div class="passenger-row">
                                <div class="passenger-left">
                                    <div style="font-weight:600">{{ $passenger->name }}</div>
                                    <div class="small">Passport: {{ $passenger->passport_number }}</div>
                                    <div class="small">Seat: {{ $passenger->seat_label ?? '—' }}</div>
                                    <div class="small">Status: {{ $passenger->status ?? 'approved' }}</div>
                                </div>
                                <div>
                                    <form method="POST" action="{{ route('operator.passenger.updateStatus', $passenger->id) }}" style="display:inline-block">
                                        @csrf
                                        <select name="status" class="select">
                                            <option value="approved" {{ ($passenger->status ?? 'approved')=='approved' ? 'selected' : '' }}>Approve</option>
                                            <option value="disapproved" {{ ($passenger->status ?? '')=='disapproved' ? 'selected' : '' }}>Disapprove</option>
                                        </select>
                                        <button class="btn" type="submit">Apply</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
