<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Flights</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        .navbar-right {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-btn {
            background-color: #667eea;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.95rem;
            transition: background-color 0.3s ease;
            display: inline-block;
        }

        .nav-btn:hover {
            background-color: #764ba2;
        }

        .nav-logout-form {
            display: inline;
        }

        .nav-logout-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.95rem;
            transition: background-color 0.3s ease;
        }

        .nav-logout-btn:hover {
            background-color: #c0392b;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .page-header {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-header h1 {
            color: #333;
            font-size: 2rem;
        }

        .back-btn {
            background-color: #95a5a6;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .back-btn:hover {
            background-color: #7f8c8d;
        }

        .bookings-grid {
            display: grid;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .booking-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .booking-ref {
            font-weight: 700;
            color: #667eea;
            font-size: 1.1rem;
        }

        .booking-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .flight-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .info-block {
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }

        .info-label {
            font-size: 0.85rem;
            color: #7f8c8d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .info-value {
            font-size: 1.1rem;
            color: #333;
            font-weight: 500;
        }

        .passengers-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #f0f0f0;
        }

        .passengers-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }

        .passengers-list {
            list-style: none;
            padding-left: 0;
        }

        .passenger-item {
            background-color: #f0f7ff;
            padding: 0.75rem;
            margin: 0.5rem 0;
            border-radius: 4px;
            border-left: 3px solid #667eea;
            font-size: 0.9rem;
        }

        .passenger-name {
            font-weight: 500;
            color: #333;
        }

        .passenger-seat {
            color: #667eea;
            font-weight: 600;
        }

        .passenger-passport {
            color: #7f8c8d;
            font-size: 0.85rem;
        }

        .booking-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background-color 0.3s ease;
            display: inline-block;
        }

        .btn-view {
            background-color: #3498db;
            color: white;
        }

        .btn-view:hover {
            background-color: #2980b9;
        }

        .btn-cancel {
            background-color: #e74c3c;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #c0392b;
        }

        .empty-state {
            background: white;
            border-radius: 8px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .empty-state h2 {
            color: #333;
            margin-bottom: 0.75rem;
            font-size: 1.5rem;
        }

        .empty-state p {
            color: #7f8c8d;
            margin-bottom: 1.5rem;
        }

        .empty-state-btn {
            background-color: #667eea;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
            font-size: 0.95rem;
        }

        .empty-state-btn:hover {
            background-color: #764ba2;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .pagination a, .pagination span {
            padding: 0.5rem 0.75rem;
            border-radius: 4px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #667eea;
            background: white;
            transition: all 0.3s ease;
        }

        .pagination a:hover {
            background-color: #667eea;
            color: white;
        }

        .pagination span.current {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-brand">✈️ FlightMgmt</div>
        <div class="navbar-right">
            @auth
                <span style="color: white;">👤 {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="nav-logout-form">
                    @csrf
                    <button type="submit" class="nav-logout-btn">Logout</button>
                </form>
            @else
                <a href="{{ route('login.page') }}" class="nav-btn">Login</a>
                <a href="{{ route('register.page') }}" class="nav-btn">Register</a>
            @endauth
        </div>
    </div>

    <div class="container">
        @if(isset($unreadNotifications) && $unreadNotifications->count() > 0)
            <div style="margin-bottom:16px;">
                @foreach($unreadNotifications as $note)
                    <div style="background:#fff6c2;padding:10px;border:1px solid #fde68a;border-radius:6px;margin-bottom:8px;color:#92400e">{{ $note->message }}</div>
                @endforeach
            </div>
        @endif
        <!-- Page Header -->
        <div class="page-header">
            <h1>📋 My Flights</h1>
            <a href="{{ route('flights.index') }}" class="back-btn">← Back to Flights</a>
        </div>

        @if($bookings->count() > 0)
            <!-- Bookings Grid -->
            <div class="bookings-grid">
                @foreach($bookings as $booking)
                    <div class="booking-card">
                        <div class="booking-header">
                            <div>
                                <div class="booking-ref">Booking #{{ strtoupper(substr(md5($booking->id), 0, 8)) }}</div>
                                <div class="booking-date">{{ $booking->created_at->format('M d, Y - h:i A') }}</div>
                            </div>
                        </div>

                        <!-- Flight Information -->
                        <div class="flight-info">
                            <div class="info-block">
                                <div class="info-label">Flight</div>
                                <div class="info-value">{{ $booking->flight->flight_number ?? 'N/A' }}</div>
                            </div>
                            <div class="info-block">
                                <div class="info-label">Route</div>
                                <div class="info-value">
                                    {{ $booking->flight->origin ?? 'N/A' }} → {{ $booking->flight->destination ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="info-block">
                                <div class="info-label">Departure</div>
                                <div class="info-value">
                                    @if(isset($booking->flight) && $booking->flight->departure_time)
                                        {{ $booking->flight->departure_time->format('M d, h:i A') }}
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                            <div class="info-block">
                                <div class="info-label">Countdown</div>
                                <div class="info-value countdown" data-departure="{{ isset($booking->flight) && $booking->flight->departure_time ? $booking->flight->departure_time->toIso8601String() : '' }}">
                                    @if(isset($booking->flight) && $booking->flight->departure_time)
                                        Calculating...
                                    @else
                                        N/A
                                    @endif
                                </div>
                            </div>
                            <div class="info-block">
                                <div class="info-label">Airplane</div>
                                <div class="info-value">{{ $booking->flight->airplane->model ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <!-- Passengers Section -->
                        <div class="passengers-section">
                            <div class="passengers-title">✈️ Passengers ({{ $booking->passengers->count() }})</div>
                            <ul class="passengers-list">
                                @foreach($booking->passengers as $passenger)
                                    <li class="passenger-item">
                                        <div class="passenger-name">{{ $passenger->name }}</div>
                                        <div style="margin-top: 0.25rem; font-size: 0.85rem;">
                                            <span class="passenger-seat">Seat: {{ $passenger->seat_label }}</span>
                                            <span class="passenger-passport" style="margin-left: 1rem;">Passport: {{ $passenger->passport_number }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Actions -->
                        <div class="booking-actions">
                            <a href="{{ route('booking.confirmation', $booking->id) }}" class="action-btn btn-view">View Details</a>
                            @php
                                $allApproved = $booking->passengers->count() > 0 && $booking->passengers->where('status', 'approved')->count() === $booking->passengers->count();
                            @endphp
                            @if($allApproved)
                                <a href="{{ route('booking.downloadTicket', $booking->id) }}" class="action-btn btn-view" style="background-color:#2ecc71">Download Ticket</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($bookings->hasPages())
                <div class="pagination">
                    {{ $bookings->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <h2>No Bookings Yet</h2>
                <p>You haven't booked any flights yet. Start exploring and book your next flight now!</p>
                <a href="{{ route('flights.index') }}" class="empty-state-btn">Browse Flights</a>
            </div>
        @endif
    </div>
</body>
<script>
    (function() {
        const elements = document.querySelectorAll('.countdown');

        function formatDuration(ms) {
            if (ms <= 0) return 'Departed';
            const totalSeconds = Math.floor(ms / 1000);
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;
            const parts = [];
            if (days) parts.push(days + 'd');
            parts.push(hours.toString().padStart(2, '0') + 'h');
            parts.push(minutes.toString().padStart(2, '0') + 'm');
            parts.push(seconds.toString().padStart(2, '0') + 's');
            return parts.join(' ');
        }

        function tick() {
            const now = Date.now();
            elements.forEach(el => 
            {
                const iso = el.getAttribute('data-departure');
                if (!iso) {
                    el.textContent = 'N/A';
                    return;
                }
                const target = Date.parse(iso);
                if (Number.isNaN(target)) {
                    el.textContent = 'N/A';
                    return;
                }
                const remaining = target - now;
                el.textContent = formatDuration(remaining);
            });
        }

        tick();
        setInterval(tick, 1000);
    })();
</script>
</html>
