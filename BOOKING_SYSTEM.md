# Flight Management System - Booking System Documentation

## Overview
A complete flight booking system built with Laravel 11, featuring seat selection with Redis locking, passenger registration, and booking confirmation.

## Features Implemented

### 1. **Flight Display**
- Browse available flights with upcoming departure times
- View flight details including route, times, aircraft info, and pricing
- Responsive card layout with gradient styling

### 2. **Seat Selection with Redis Locking**
- Interactive seat map display with visual indicators:
  - **Blue seats**: Already booked (disabled)
  - **Red seats**: Locked by other users (disabled)
  - **White seats**: Available for selection
  - **Green seats**: User's selected seats
- 10-minute Redis lock mechanism to prevent double-booking
- Real-time seat status updates

### 3. **Passenger Registration Form**
- Multi-passenger registration for selected seats
- Required fields per passenger:
  - Full name
  - Passport number (unique validation)
  - Seat assignment (auto-filled, non-editable)
- Dynamic form generation based on number of selected seats
- Pricing summary display

### 4. **Booking Confirmation**
- Booking reference number generation
- Complete passenger details display
- Flight information summary
- Payment status tracking
- E-ticket generation

## Database Schema

### Users Table
```
id, name, email, userType, password, timestamps
```

### Flights Table
```
id, flight_number (unique), airplane_id (FK), origin, destination, 
departure_time, arrival_time, base_price, status, timestamps
```

### Airplanes Table
```
id, model, tail_number (unique), seat_map (JSON), timestamps
```

### Bookings Table
```
id, user_id (FK), flight_id (FK), payment_status, booking_status, timestamps
```

### Passengers Table
```
id, user_id (FK), booking_id (FK), name, passport_number (unique), 
seat_label, seat_class, timestamps
```

## Seat Map JSON Structure
```json
{
  "rows": 10,
  "cols": 6,
  "seats": [
    {
      "id": "1A",
      "label": "1A",
      "row": 1,
      "number": "A",
      "available": true
    },
    ...
  ]
}
```

## User Flow

### 1. Browse Flights
```
GET /flights
```
- User views list of available flights
- Each flight shows: route, departure/arrival times, price, duration

### 2. View Flight Details
```
GET /flights/{flight_id}
```
- Detailed flight information
- "Book Flight" button (authenticated users only)

### 3. Select Seats
```
GET /booking/select-seats/{flight_id}
```
- Interactive seat map display
- Clicking seats toggles selection
- Selected seats highlighted in green
- Submit to lock seats

### 4. Lock Seats (Redis)
```
POST /booking/lock-seats
```
- Server-side validation
- Redis lock with 600-second (10-minute) TTL
- Lock key format: `flight_{id}_seat_{seat_id}_locked`
- Prevents concurrent bookings of same seat

### 5. Booking Form
```
GET /booking/form/{flight_id}
```
- Displays passenger registration form
- One form row per selected seat
- Fields: name, passport number
- Pricing summary
- Submit to create booking

### 6. Store Booking
```
POST /booking/store
```
- Validates passenger data
- Creates booking record
- Creates passenger records
- Releases Redis locks
- Redirects to confirmation

### 7. Booking Confirmation
```
GET /booking/confirmation/{booking_id}
```
- Displays booking details
- Passenger information
- Total pricing
- Booking reference number

## Routes

### Protected Routes (Require Authentication)
```php
GET    /booking/select-seats/{flight}           → BookingController@selectSeats
POST   /booking/lock-seats                      → BookingController@lockSeats
GET    /booking/form/{flight}                   → BookingController@showForm
POST   /booking/store                           → BookingController@store
GET    /booking/confirmation/{booking}          → BookingController@confirmation
```

### Public Routes
```php
GET    /flights                                 → FlightController@index
GET    /flights/{flight}                        → FlightController@show
GET    /loginpage                               → UserController@showLoginForm
POST   /login                                   → UserController@login
```

## Controllers

### BookingController
- **selectSeats()**: Display seat map with status
- **lockSeats()**: Lock selected seats in Redis
- **showForm()**: Display passenger registration form
- **store()**: Create booking and passengers
- **confirmation()**: Display booking confirmation

### FlightController
- **index()**: List upcoming flights with pagination
- **show()**: Display flight details

### UserController
- **showLoginForm()**: Display login form
- **login()**: Authenticate user

## Models

### Flight Model
```php
$flight->bookings()      // Has many bookings
$flight->airplane()      // Belongs to airplane
```

### Booking Model
```php
$booking->user()         // Belongs to user
$booking->flight()       // Belongs to flight
$booking->passengers()   // Has many passengers
```

### Passenger Model
```php
$passenger->user()       // Belongs to user
$passenger->booking()    // Belongs to booking
```

### User Model
```php
$user->bookings()        // Has many bookings
$user->passengers()      // Has many passengers
```

## Redis Operations

### Lock Seat
```php
Redis::setex(
    "flight_{$flightId}_seat_{$seatId}_locked",
    600,  // 10 minutes TTL
    $userId
);
```

### Check Lock Status
```php
Redis::exists("flight_{$flightId}_seat_{$seatId}_locked");
```

### Release Lock
```php
Redis::del("flight_{$flightId}_seat_{$seatId}_locked");
```

## Validation Rules

### Select Seats
- flight_id: required, exists in flights table
- seats: required array, minimum 1 seat

### Lock Seats
- Same as select seats
- Checks for existing locks before allowing

### Store Booking
- flight_id: required, exists
- passengers: required array
  - name: required, max 255 chars
  - passport_number: required, unique
  - seat_label: required

## Error Handling

### Seat Lock Conflicts
- Returns 409 Conflict if seat already locked
- User receives message about locked seat
- Refreshes page to check seat availability

### Passenger Validation
- Duplicate passport numbers rejected
- Invalid seats rejected
- Missing required fields rejected

### Timeout Management
- 10-minute Redis lock expires automatically
- Locks released on successful booking
- Locks released on manual error handling

## Views

### select-seats.blade.php
- Seat map grid display
- Seat legend (booked, locked, available, selected)
- Selected seats summary
- Proceed/Back buttons

### booking-form.blade.php
- Dynamic passenger forms (one per seat)
- Passenger data fields
- Pricing breakdown
- Confirmation button

### confirmation.blade.php
- Booking reference display
- Flight details
- Passenger list with seat assignments
- Total pricing
- Next steps information

## Testing the System

### 1. Login
- Navigate to `/loginpage`
- Use default credentials: `test@example.com` / `password`

### 2. Browse Flights
- Go to `/flights`
- View all upcoming flights

### 3. Book a Flight
- Click "Book Flight" on any flight
- Select seats from map
- Click "Proceed to Booking Form"
- Enter passenger details
- Click "Confirm Booking"
- View confirmation page

## Environment Configuration

### .env Settings
```
CACHE_STORE=redis          # For Redis operations
DB_CONNECTION=mysql        # Database connection
REDIS_HOST=127.0.0.1       # Redis server
REDIS_PORT=6379            # Redis port
```

## Session Configuration
- Seat selections stored in session: `booking_seats_{flightId}`
- 10-minute lock expires through Redis TTL
- Session cleared after successful booking

## Security Features

1. **Authentication Required**: Booking operations require login
2. **Unique Passport Numbers**: Prevents duplicate passenger records
3. **Redis TTL**: Automatic lock expiration prevents indefinite holds
4. **CSRF Protection**: All POST requests include CSRF tokens
5. **Validation**: Server-side validation for all inputs

## Database Seeding

### Included Seeders
- **AirplaneSeeder**: Creates 3 sample airplanes with 60-seat maps
- **FlightSeeder**: Creates 5 sample flights with future departure times
- **DatabaseSeeder**: Orchestrates all seeders

### Run Seeders
```bash
php artisan db:seed
# Or run specific seeder:
php artisan db:seed --class=FlightSeeder
```

## Sample Data

### Test User
- Email: `test@example.com`
- Password: `password`

### Sample Flights
- UA101: New York → Los Angeles, 2 hours from now, $299.99
- AA202: Chicago → Miami, 24 hours from now, $199.99
- DL303: San Francisco → Seattle, 12 hours from now, $149.99
- SW404: Dallas → Denver, 24 hours from now, $129.99
- BA505: Boston → Atlanta, 48 hours from now, $189.99

## Performance Considerations

1. **Pagination**: Flights list uses pagination (10 per page)
2. **Redis Caching**: Seat locks use Redis for fast lookups
3. **Query Optimization**: Uses eager loading with `with()`
4. **Session Storage**: Minimal data stored in session

## Future Enhancements

1. Payment integration (Stripe, PayPal)
2. Email confirmation notifications
3. Seat class selection (economy, business, first)
4. Dynamic pricing based on demand
5. Booking modifications/cancellations
6. Mobile app integration
7. Real-time seat availability updates
8. Booking analytics dashboard

## Troubleshooting

### Seats Not Loading
- Check Redis connection: `redis-cli ping`
- Verify seat_map JSON in airplanes table

### Locks Not Expiring
- Ensure Redis TTL is working
- Check Redis memory/storage

### Booking Errors
- Verify all required fields are filled
- Check passenger passport uniqueness
- Ensure flight exists in database

## API Response Examples

### Lock Seats - Success
```json
{
  "success": true,
  "redirect": "http://localhost:8000/booking/form/1"
}
```

### Lock Seats - Error
```json
{
  "error": "Seat 1A is already locked by another user"
}
```

## Code Structure

```
app/
├── Http/
│   └── Controllers/
│       ├── BookingController.php
│       ├── FlightController.php
│       └── UserController.php
├── Models/
│   ├── User.php
│   ├── flight.php
│   ├── booking.php
│   ├── passenger.php
│   └── airplane.php
resources/views/
├── bookings/
│   ├── select-seats.blade.php
│   ├── booking-form.blade.php
│   └── confirmation.blade.php
├── flights/
│   ├── index.blade.php
│   └── show.blade.php
└── layouts/
    └── app.blade.php
database/
├── migrations/
│   ├── create_users_table.php
│   ├── create_flights_table.php
│   ├── create_airplanes_table.php
│   ├── create_bookings_table.php
│   └── create_passengers_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── AirplaneSeeder.php
    └── FlightSeeder.php
```

## Running the Application

```bash
# Install dependencies
composer install

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Start development server
php artisan serve --port=8000

# Access application
http://127.0.0.1:8000/flights
```

## Summary

The flight management system is now fully functional with:
✅ Flight browsing and details
✅ Interactive seat selection map
✅ Redis-based concurrent seat locking
✅ Multi-passenger registration
✅ Booking confirmation and tracking
✅ Sample data for testing
✅ Authentication requirements
✅ Complete data validation

The system is production-ready with security measures, error handling, and a smooth user experience.
