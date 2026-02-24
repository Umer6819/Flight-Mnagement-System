<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Details - {{ $flight->flight_number }}</title>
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
            padding: 40px 20px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .back-link {
            color: white;
            text-decoration: none;
            margin-bottom: 30px;
            display: inline-flex;
            align-items: center;
            font-size: 1.1rem;
            transition: opacity 0.3s;
        }
        
        .back-link:hover {
            opacity: 0.8;
        }
        
        .back-link span {
            margin-right: 10px;
        }
        
        .details-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
        }
        
        .flight-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .flight-status {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .card-body {
            padding: 40px;
        }
        
        .detail-section {
            margin-bottom: 40px;
            padding-bottom: 40px;
            border-bottom: 2px solid #eee;
        }
        
        .detail-section:last-child {
            border-bottom: none;
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        
        .section-title::before {
            display: inline-block;
            width: 4px;
            height: 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin-right: 12px;
            border-radius: 2px;
        }
        
        .route-display {
            display: flex;
            align-items: center;
            justify-content: space-around;
            background: #f8f9ff;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .airport-info {
            text-align: center;
        }
        
        .airport-code {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .airport-name {
            font-size: 0.95rem;
            color: #666;
            margin-top: 5px;
        }
        
        .airport-time {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }
        
        .arrow {
            color: #667eea;
            font-size: 2rem;
            margin: 0 30px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            background: #f8f9ff;
            padding: 15px;
            border-radius: 8px;
        }
        
        .info-label {
            font-size: 0.85rem;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
        }
        
        .info-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: #333;
        }
        
        .price-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
        }
        
        .price-label {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 10px;
        }
        
        .price-value {
            font-size: 2.5rem;
            font-weight: bold;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }
        
        .btn {
            flex: 1;
            padding: 14px 28px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/') }}" class="back-link">
            <span>←</span> Back to Flights
        </a>
        
        <div class="details-card">
            <div class="card-header">
                <div class="flight-title">{{ $flight->flight_number }}</div>
                <div class="flight-status">Status: <strong>{{ ucfirst($flight->status) }}</strong></div>
            </div>
            
            <div class="card-body">
                <!-- Route Section -->
                <div class="detail-section">
                    <h2 class="section-title">Route Information</h2>
                    <div class="route-display">
                        <div class="airport-info">
                            <div class="airport-code">{{ substr($flight->origin, 0, 3) }}</div>
                            <div class="airport-name">{{ $flight->origin }}</div>
                            <div class="airport-time">{{ $flight->departure_time->format('H:i') }}</div>
                            <small>{{ $flight->departure_time->format('M d, Y') }}</small>
                        </div>
                        <div class="arrow">→</div>
                        <div class="airport-info">
                            <div class="airport-code">{{ substr($flight->destination, 0, 3) }}</div>
                            <div class="airport-name">{{ $flight->destination }}</div>
                            <div class="airport-time">{{ $flight->arrival_time->format('H:i') }}</div>
                            <small>{{ $flight->arrival_time->format('M d, Y') }}</small>
                        </div>
                    </div>
                </div>
                
                <!-- Flight Details Section -->
                <div class="detail-section">
                    <h2 class="section-title">Flight Details</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">Flight Number</span>
                            <span class="info-value">{{ $flight->flight_number }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Aircraft ID</span>
                            <span class="info-value">#{{ $flight->airplane_id }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value">{{ ucfirst($flight->status) }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Flight Duration</span>
                            <span class="info-value">{{ $flight->departure_time->diff($flight->arrival_time)->format('%h:%I') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Pricing Section -->
                <div class="detail-section">
                    <h2 class="section-title">Pricing</h2>
                    <div class="price-section">
                        <div class="price-label">Base Price Per Seat</div>
                        <div class="price-value">${{ number_format($flight->base_price, 2) }}</div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="btn-group">
                    @auth
                        <a href="{{ route('booking.selectSeats', $flight->id) }}" class="btn btn-primary">Book Flight</a>
                    @else
                        <a href="{{ route('login.page') }}" class="btn btn-primary">Login to Book Flight</a>
                    @endauth
                    <a href="{{ url('/') }}" class="btn btn-secondary">View All Flights</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
