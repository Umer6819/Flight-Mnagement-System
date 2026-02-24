<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Flights</title>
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
            padding: 0;
        }

        /* Header Styles */
        .navbar {
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding: 15px 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info span {
            font-size: 0.95rem;
        }

        .nav-btn {
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .nav-btn-primary {
            background: white;
            color: #667eea;
        }

        .nav-btn-primary:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
        }

        .nav-btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .nav-btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .content-section {
            padding: 40px 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            color: white;
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .filters {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 18px;
            margin-bottom: 28px;
        }

        .filter-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            margin-bottom: 12px;
        }

        .filter-group label {
            display: block;
            font-size: 0.9rem;
            color: #374151;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
            background: #f9fafb;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn-filter-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(102,126,234,0.35);
        }

        .btn-filter-secondary {
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .flights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .flight-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .flight-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .flight-number {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .status-badge {
            background: rgba(255,255,255,0.3);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: bold;
        }
        
        .card-body {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .route {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }
        
        .airport {
            text-align: center;
        }
        
        .airport-code {
            font-size: 1.8rem;
            font-weight: bold;
            color: #333;
            line-height: 1;
        }
        
        .airport-name {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }
        
        .arrow {
            color: #667eea;
            font-size: 1.5rem;
            margin: 0 15px;
        }
        
        .flight-info {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 0.95rem;
        }
        
        .info-label {
            color: #666;
            font-weight: 500;
        }
        
        .info-value {
            color: #333;
            font-weight: bold;
        }
        
        .price {
            font-size: 1.3rem;
            color: #667eea;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .btn-details {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-details:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .no-flights {
            text-align: center;
            color: white;
            font-size: 1.2rem;
            padding: 40px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }
        
        .pagination a, .pagination span {
            padding: 8px 12px;
            border-radius: 6px;
            background: white;
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
        }
        
        .pagination .active span {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <div class="navbar">
        <div class="navbar-container">
            <a href="{{ route('flights.index') }}" class="navbar-brand">
                ✈️ Flight Management
            </a>
            <div class="navbar-right">
                @auth
                    <div class="user-info">
                        <span>👤 {{ Auth::user()->name }}</span>
                    </div>
                    <a href="{{ route('bookings.myFlights') }}" class="nav-btn nav-btn-primary">
                        📋 My Flights
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="nav-btn nav-btn-secondary">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login.page') }}" class="nav-btn nav-btn-primary">
                        Login
                    </a>
                    <a href="{{ route('register.page') }}" class="nav-btn nav-btn-secondary">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content-section">
        <div class="container">
            <h1>✈️ Upcoming Flights</h1>

            <!-- Filters -->
            <div class="filters">
                <form method="GET" action="{{ route('flights.index') }}">
                    <div class="filter-grid">
                        <div class="filter-group">
                            <label for="q">Search (flight #, origin, destination)</label>
                            <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="e.g., FL123 or New York">
                        </div>
                        <div class="filter-group">
                            <label for="origin">Origin</label>
                            <input type="text" id="origin" name="origin" value="{{ $filters['origin'] ?? '' }}" placeholder="Origin city">
                        </div>
                        <div class="filter-group">
                            <label for="destination">Destination</label>
                            <input type="text" id="destination" name="destination" value="{{ $filters['destination'] ?? '' }}" placeholder="Destination city">
                        </div>
                        <div class="filter-group">
                            <label for="depart_from">Departure from</label>
                            <input type="date" id="depart_from" name="depart_from" value="{{ $filters['depart_from'] ?? '' }}">
                        </div>
                        <div class="filter-group">
                            <label for="depart_to">Departure to</label>
                            <input type="date" id="depart_to" name="depart_to" value="{{ $filters['depart_to'] ?? '' }}">
                        </div>
                        <div class="filter-group">
                            <label for="status">Status</label>
                            <select id="status" name="status">
                                <option value="">Any status</option>
                                @php $statusVal = $filters['status'] ?? ''; @endphp
                                <option value="scheduled" {{ $statusVal === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                <option value="delayed" {{ $statusVal === 'delayed' ? 'selected' : '' }}>Delayed</option>
                                <option value="canceled" {{ $statusVal === 'canceled' ? 'selected' : '' }}>Canceled</option>
                                <option value="cancelled" {{ $statusVal === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="departed" {{ $statusVal === 'departed' ? 'selected' : '' }}>Departed</option>
                                <option value="arrived" {{ $statusVal === 'arrived' ? 'selected' : '' }}>Arrived</option>
                            </select>
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="btn-filter-primary">Apply Filters</button>
                        <a href="{{ route('flights.index') }}" class="btn-filter-secondary" style="text-decoration:none;display:inline-block">Clear</a>
                    </div>
                </form>
            </div>
        
            @if($flights->count() > 0)
                <div class="flights-grid">
                    @foreach($flights as $flight)
                        <div class="flight-card">
                            <div class="card-header">
                                <div class="flight-number">{{ $flight->flight_number }}</div>
                                <div class="status-badge">{{ $flight->status }}</div>
                            </div>
                        

                        <div class="card-body">
                            <div class="route">
                                <div class="airport">
                                    <div class="airport-code">{{ substr($flight->origin, 0, 3) }}</div>
                                    <div class="airport-name">{{ $flight->origin }}</div>
                                </div>
                                <div class="arrow">→</div>
                                <div class="airport">
                                    <div class="airport-code">{{ substr($flight->destination, 0, 3) }}</div>
                                    <div class="airport-name">{{ $flight->destination }}</div>
                                </div>
                            </div>
                            
                            <div class="flight-info">
                                <div class="info-row">
                                    <span class="info-label">Departure:</span>
                                    <span class="info-value">{{ $flight->departure_time->format('M d, Y H:i') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Arrival:</span>
                                    <span class="info-value">{{ $flight->arrival_time->format('M d, Y H:i') }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Duration:</span>
                                    <span class="info-value">{{ $flight->departure_time->diff($flight->arrival_time)->format('%h:%I') }}</span>
                                </div>
                            </div>
                            
                            <div class="price">
                                ${{ number_format($flight->base_price, 2) }}
                            </div>
                            
                            <a href="{{ route('flights.show', $flight->id) }}" class="btn-details">View Details</a>
                        </div>
                    </div>
                @endforeach
                </div>
                
                <div class="pagination">
                    {{ $flights->links() }}
                </div>
            @else
                <div class="no-flights">
                    <p>No upcoming flights available at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
