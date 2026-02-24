# Flight Management System - Complete Documentation

## Table of Contents
1. [System Overview](#system-overview)
2. [Database Schema & Tables](#database-schema--tables)
3. [Authentication & Sessions](#authentication--sessions)
4. [CRUD Operations](#crud-operations)
5. [Relational CRUD](#relational-crud)
6. [User Workflows](#user-workflows)
7. [Key Features](#key-features)

---

## System Overview

The Flight Management System is a Laravel-based web application that manages flight bookings, seat allocations, passenger management, and administrative controls. It supports three user types:
- **Customer**: Can browse flights, book seats, manage their bookings
- **Operator**: Can approve/disapprove passengers and manage flights
- **Admin**: Full control over flights, airplanes, users, passengers, and operators

### Technology Stack
- **Framework**: Laravel (PHP)
- **Database**: MySQL
- **Frontend**: Blade Templates with Tailwind CSS
- **Email**: Laravel Mail (Mailable classes)
- **Session Management**: Laravel sessions

---

## Database Schema & Tables

### 1. `users` Table
Stores user information and authentication credentials.

```
Columns:
- id (PK, bigint unsigned)
- name (varchar 255)
- email (varchar 255, unique)
- userType (varchar 255) [customer, operator, admin]
- password (varchar 255, hashed)
- created_at (timestamp)
- updated_at (timestamp)

Purpose: Core user authentication and role management
Relationships:
  - Has many bookings
  - Has many passengers
  - Has many user notifications
```

**CRUD Examples:**
- **Create**: Registration (UserController@register)
- **Read**: Login verification (UserController@login)
- **Update**: User edit (AdminController@createUser) 
- **Delete**: Admin deletes user (AdminController@deleteUser)

---

### 2. `airplanes` Table
Stores airplane information and seating configuration.

```
Columns:
- id (PK, bigint unsigned)
- model (varchar 255) [e.g., Boeing 747]
- tail_number (integer)
- seat_map (json) [{ rows: 10, cols: 6 }]
- created_at (timestamp)
- updated_at (timestamp)

Purpose: Aircraft inventory and seat configuration
Relationships:
  - Has many flights
```

**CRUD Examples:**
- **Create**: Admin creates airplane (AdminController@createAirplane)
- **Read**: Fetch airplane details for flights
- **Update**: Admin edits airplane config (AdminController@updateAirplane)
- **Delete**: Admin deletes airplane (AdminController@deleteAirplane)

---

### 3. `flights` Table
Stores flight information including routes, times, and pricing.

```
Columns:
- id (PK, bigint unsigned)
- flight_number (varchar 255) [e.g., FL123]
- airplane_id (FK -> airplanes.id)
- origin (varchar 255) [departure city]
- destination (varchar 255) [arrival city]
- departure_time (datetime)
- arrival_time (datetime)
- base_price (decimal 10,2)
- status (varchar 255) [scheduled, delayed, canceled, departed, arrived]
- created_at (timestamp)
- updated_at (timestamp)

Purpose: Flight scheduling and routing
Relationships:
  - Belongs to airplane
  - Has many bookings
  - Has many passengers (through bookings)
```

**CRUD Examples:**
- **Create**: Admin creates flight (AdminController@createFlight)
- **Read**: List all upcoming flights (FlightController@index with filters)
- **Update**: Admin edits flight or updates status (AdminController@updateFlight, updateFlightStatus)
- **Delete**: Admin deletes flight (AdminController@deleteFlight) [cascades to bookings, passengers]

---

### 4. `bookings` Table
Stores passenger booking records linking users to flights.

```
Columns:
- id (PK, bigint unsigned)
- user_id (FK -> users.id, cascade delete)
- flight_id (FK -> flights.id, cascade delete)
- booking_status (varchar 255) [confirmed, pending, cancelled]
- created_at (timestamp)
- updated_at (timestamp)

Purpose: Track user flight bookings
Relationships:
  - Belongs to user
  - Belongs to flight
  - Has many passengers
```

**CRUD Examples:**
- **Create**: Customer books flight (BookingController@store)
- **Read**: Fetch booking details with passengers (BookingController@confirmation)
- **Update**: Cascade update on flight/user deletion
- **Delete**: User cancels booking (soft delete via flight cancellation)

---

### 5. `passengers` Table
Stores individual passenger details per booking.

```
Columns:
- id (PK, bigint unsigned)
- user_id (FK -> users.id, cascade delete)
- booking_id (FK -> bookings.id, cascade delete)
- name (varchar 255)
- passport_number (varchar 255)
- seat_label (varchar 255, nullable) [e.g., A1, B2]
- seat_class (varchar 255) [economy, business, etc]
- status (varchar 255, nullable) [pending, approved, disapproved]
- created_at (timestamp)
- updated_at (timestamp)

Composite Unique Constraint: (user_id, passport_number)
  - Prevents duplicate passports per user

Purpose: Passenger manifest per booking
Relationships:
  - Belongs to user
  - Belongs to booking
```

**CRUD Examples:**
- **Create**: Auto-created during booking (BookingController@store)
- **Read**: List passengers for flight approval (AdminController@index, OperatorController@index)
- **Update**: Operator/Admin approve/disapprove passenger (OperatorController@updatePassengerStatus, AdminController@updatePassengerStatus)
- **Delete**: Cascade delete when booking/user deleted

---

### 6. `password_reset_otps` Table
Stores one-time passwords for password reset flow.

```
Columns:
- id (PK, bigint unsigned)
- email (varchar 255, indexed)
- otp (varchar 255) [6-digit code]
- expires_at (datetime)
- created_at (timestamp)
- updated_at (timestamp)

Purpose: Secure password reset via OTP
Relationships: None (independent lookup by email)
```

**CRUD Examples:**
- **Create**: Generate OTP on forgot password (UserController@sendResetOTP)
- **Read**: Verify OTP on reset password (UserController@resetPassword)
- **Delete**: Auto-delete after password reset or expiration

---

### 7. `user_notifications` Table
Stores system notifications for users.

```
Columns:
- id (PK, bigint unsigned)
- user_id (FK -> users.id, cascade delete)
- type (varchar 255) [booking_confirmed, ticket_sent, passenger_disapproved, flight_canceled, etc]
- message (text)
- read_at (datetime, nullable)
- created_at (timestamp)
- updated_at (timestamp)

Purpose: User event log and notifications
Relationships:
  - Belongs to user
```

**CRUD Examples:**
- **Create**: System auto-creates on events (booking, approval, cancellation)
- **Read**: Display on user dashboard
- **Update**: Mark as read
- **Delete**: Manual cleanup or cascade via user deletion

---

## Authentication & Sessions

### Authentication Flow

#### **User Registration (Customer)**
1. User fills registration form (name, email, password)
2. `UserController@register` validates input:
   - Email must be unique
   - Password min 6 chars, must be confirmed
3. Password hashed via `Hash::make()` (bcrypt)
4. User record created with `userType = 'customer'`
5. User auto-logged in via `Auth::login()`
6. Session regenerated via `$request->session()->regenerate()`
7. Redirected to flights index

```php
// Session data set:
Session: {
  'login_web': <user_id>,  // Laravel stores user in session
  '_token': <csrf_token>   // CSRF protection
}
```

#### **User Login**
1. User enters email + password
2. `UserController@login` validates and attempts `Auth::attempt($credentials)`
3. Laravel hashes input password and compares with DB record
4. On success:
   - Session created with user ID
   - Role checked (admin → admin dashboard, operator → operator dashboard, customer → flights)
   - Redirected to appropriate dashboard
5. On failure: Redirect back with error message

#### **Role-Based Access Control**
```php
// Middleware protection in routes/web.php
Route::middleware('auth')->group(function () {
  // Protected routes
});

// In controllers:
public function ensureAdmin() {
  if (Auth::user()?->userType !== 'admin') abort(403);
}
public function ensureOperator() {
  if (Auth::user()?->userType !== 'operator') abort(403);
}
```

#### **Logout**
1. `UserController@logout` called
2. `Auth::logout()` destroys session
3. `$request->session()->invalidate()` clears all session data
4. CSRF token regenerated for next login
5. Redirect to login page

---

### Password Reset (OTP-Based)

#### **Step 1: Request Reset**
1. User clicks "Forgot password?" on login page
2. Enters email on `/forgot-password` form
3. `UserController@sendResetOTP` validates email exists in `users` table
4. Generates 6-digit OTP: `str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT)`
5. Deletes any old OTP for this email
6. Creates new `password_reset_otps` record:
   - email, otp, expires_at (now + 10 min)
7. Sends email via `PasswordResetOTPMail` mailable
8. **Persists email to session**: `session(['email' => $email])`
9. Redirects to `/reset-password` (verify OTP page)

#### **Step 2: Verify OTP & Reset Password**
1. User enters OTP + new password + confirm password on `/reset-password`
2. `UserController@resetPassword` validates:
   - Email exists
   - OTP is exactly 6 digits
   - Password min 6 chars, confirmed
3. Fetches OTP record: `PasswordResetOTP::where('email', $email)->where('otp', $otp)->first()`
4. If not found or expired (expires_at < now): Error, no password change
5. If valid:
   - Updates user password: `$user->password = Hash::make($request->password)`
   - Deletes OTP record
   - Clears email from session: `session()->forget('email')`
   - Redirects to login with success message

**Security Notes:**
- OTP valid for 10 minutes only
- Each new request deletes old OTPs (one active per email)
- Hashed passwords never exposed
- CSRF tokens protect forms

---

## CRUD Operations

### **Users CRUD**

#### **Create User**
- **Admin**: Via admin dashboard "Manage Users" form
- **Endpoint**: `POST /admin/user/create` (AdminController@createUser)
- **Validation**: name (required), email (unique), password (required), userType (required)
- **Action**: Create User record, hash password
- **Response**: Redirect with success

```php
User::create([
  'name' => $request->name,
  'email' => $request->email,
  'password' => Hash::make($request->password),
  'userType' => $request->userType,
]);
```

#### **Read Users**
- **Admin Dashboard**: Lists all users in "Manage Users" section
- **Endpoint**: `GET /admin/dashboard` (AdminController@index)
- **Query**: `User::all()`
- **Display**: Name, email, userType, delete button

#### **Update User**
- Currently limited; users can only self-update via registration (set at creation)
- Admin can create new users with different roles

#### **Delete User**
- **Admin**: Click "Delete" button next to user
- **Endpoint**: `POST /admin/user/{user}/delete` (AdminController@deleteUser)
- **Cascades**: 
  - All bookings deleted
  - All passengers deleted
  - All notifications deleted
- **Response**: Redirect with success

---

### **Airplanes CRUD**

#### **Create Airplane**
- **Admin**: Via "Manage Airplanes" section
- **Endpoint**: `POST /admin/airplane/create` (AdminController@createAirplane)
- **Input**: model, tail_number, rows, cols
- **Action**: Create airplane record, store seat_map as JSON
- **Response**: Redirect with success

```php
airplane::create([
  'model' => $request->model,
  'tail_number' => $request->tail_number,
  'seat_map' => [
    'rows' => $request->rows,
    'cols' => $request->cols,
  ],
]);
```

#### **Read Airplanes**
- **Admin Dashboard**: Lists all airplanes with config details
- **Flight Creation**: Dropdown to select airplane
- **Query**: `airplane::all()`

#### **Update Airplane**
- **Admin**: Click "Edit" button on airplane card
- **Endpoint**: `POST /admin/airplane/{airplane}/update` (AdminController@updateAirplane)
- **Input**: model, tail_number, rows, cols
- **Action**: Update record and seat_map
- **Response**: Redirect with success

#### **Delete Airplane**
- **Admin**: Click "Delete" button
- **Endpoint**: `POST /admin/airplane/{airplane}/delete` (AdminController@deleteAirplane)
- **Cascades**: All flights using this airplane are deleted (cascade via FK)
- **Response**: Redirect with success (confirmation required)

---

### **Flights CRUD**

#### **Create Flight**
- **Admin**: Via "Create Flight" section on admin dashboard
- **Endpoint**: `POST /admin/flight/create` (AdminController@createFlight)
- **Input**: flight_number, airplane_id, origin, destination, departure_time, arrival_time, base_price
- **Validation**: All required, departure < arrival
- **Action**: Create flight record, status defaults to 'scheduled'
- **Response**: Redirect with success

```php
flight::create([
  'flight_number' => $request->flight_number,
  'airplane_id' => $request->airplane_id,
  'origin' => $request->origin,
  'destination' => $request->destination,
  'departure_time' => $request->departure_time,
  'arrival_time' => $request->arrival_time,
  'base_price' => $request->base_price,
  'status' => 'scheduled',
]);
```

#### **Read Flights**
- **Customer**: Browse flights on `/` (flights.index)
  - Filters: search (flight #, origin, dest), origin, destination, date range, status
  - Query: Upcoming flights (departure_time > now), paginated
  - Display: Flight cards with route, times, price
- **Admin**: Manage flights section with passenger lists
- **Operator**: Approve/disapprove passengers per flight

#### **Update Flight**
- **Admin**: 
  - Edit basic details (flight #, airplane, route, times, price) via edit form
  - Change flight status (scheduled → delayed → canceled, etc)
- **Endpoint**: 
  - `POST /admin/flight/{flight}/update` (AdminController@updateFlight)
  - `POST /admin/flight/{flight}/status` (AdminController@updateFlightStatus)
- **Cascades on Cancel**: 
  - All bookings marked cancelled
  - All passengers seat_label cleared
  - Seat locks released in cache
  - User notifications created
- **Response**: Redirect with success

#### **Delete Flight**
- **Admin**: Click "Delete" flight button
- **Endpoint**: `POST /admin/flight/{flight}/delete` (AdminController@deleteFlight)
- **Cascades**: 
  - All bookings deleted
  - All passengers deleted
  - User notifications created
- **Response**: Redirect with success (confirmation required)

---

### **Bookings CRUD**

#### **Create Booking**
- **Customer**: On flight detail page, select seats and complete booking
- **Flow**:
  1. Customer selects seats on `/booking/select-seats/{flight}` (BookingController@selectSeats)
  2. Seats locked in cache (30-min expiry) via `POST /booking/lock-seats` (BookingController@lockSeats)
  3. Customer fills passenger info on `/booking/form/{flight}` (BookingController@showForm)
  4. Submit creates booking via `POST /booking/store` (BookingController@store)
- **Endpoint**: `POST /booking/store` (BookingController@store)
- **Action**:
  1. Create booking record: `booking_status = 'confirmed'`
  2. Create passenger records for each selected seat
  3. Clear seat locks from cache
  4. Create user notification: "booking_confirmed" (pending approval)
  5. **NO EMAIL SENT** (awaiting admin/operator approval)
- **Response**: Redirect to booking confirmation page

```php
$booking = booking::create([
  'user_id' => Auth::id(),
  'flight_id' => $flight_id,
  'booking_status' => 'confirmed',
]);
// Create passengers...
// Create notification: "booking_confirmed"
```

#### **Read Booking**
- **Customer**: View booking details on `/booking/confirmation/{booking}` (BookingController@confirmation)
  - Shows flight info, passengers, seats, status
- **Admin/Operator**: Passenger approval dashboard shows all bookings & passengers
- **Endpoint**: `GET /booking/confirmation/{booking}` (BookingController@confirmation)

#### **Update Booking**
- Indirectly updated via passenger approval
- Direct booking fields rarely change

#### **Delete Booking**
- Cascaded deletion when:
  - User deleted
  - Flight cancelled
- Manual cancellation not yet implemented (future feature)

---

### **Passengers CRUD**

#### **Create Passenger**
- **Auto**: Created during booking (BookingController@store)
- **Fields**: user_id, booking_id, name, passport_number, seat_label, seat_class
- **Validation**: passport_number unique per user (composite unique constraint)
- **Initial Status**: NULL or 'pending' (depends on operator/admin approval)

#### **Read Passenger**
- **Admin/Operator**: Dashboard lists all passengers per flight
- **Filter**: Can search by name, passport
- **Display**: Name, passport, seat, status, approve/disapprove buttons

#### **Update Passenger Status**
- **Operator**: Via `POST /operator/passenger/{passenger}/status` (OperatorController@updatePassengerStatus)
- **Admin**: Via `POST /admin/passenger/{passenger}/status` (AdminController@updatePassengerStatus)
- **Options**: approve → status = 'approved', disapprove → status = 'disapproved'
- **On Approve**:
  - Mark passenger approved
  - Check if ALL passengers in booking are approved
  - If yes: Send ticket email via TicketMail, create notification "ticket_sent"
- **On Disapprove**:
  - Mark passenger disapproved
  - Clear seat_label (release seat)
  - Release seat lock from cache
  - Create notification: "passenger_disapproved"
- **Response**: Redirect back with success

```php
if ($request->status === 'approved') {
  $passenger->status = 'approved';
  $passenger->save();
  
  // Check all passengers in booking
  $booking = $passenger->booking()->with('passengers')->first();
  if ($booking->passengers->where('status', 'approved')->count() === $booking->passengers->count()) {
    Mail::to($booking->user->email)->send(new TicketMail($booking));
  }
}
```

#### **Delete Passenger**
- Cascaded: When booking or user deleted

---

## Relational CRUD

### **Many-to-One (FK) Operations**

#### **Booking → User Relationship**
```
Booking.user_id → User.id

Create Booking:
  - Select user (Auth::id()) + flight
  - Create booking with these FKs

Read Booking:
  - Fetch with: booking->with('user', 'flight')
  - Access: $booking->user->name, $booking->flight->flight_number

Delete User:
  - CASCADE: All user's bookings deleted
  - Then: All passengers in those bookings deleted
```

#### **Booking → Flight Relationship**
```
Booking.flight_id → Flight.id

Create Booking:
  - Must provide valid flight_id (validation: exists:flights,id)

Update Flight Status to Cancelled:
  - Fetch all bookings: flight->bookings
  - Mark each booking booking_status = 'cancelled'
  - Release all passenger seats
  - Notify each user

Delete Flight:
  - CASCADE: All bookings deleted
  - CASCADE: All passengers deleted
```

#### **Flight → Airplane Relationship**
```
Flight.airplane_id → Airplane.id

Create Flight:
  - Must select valid airplane_id
  - Fetch airplane seat_map to validate seat counts

Update Airplane Seats:
  - All flights using airplane still reference it
  - If rows/cols change, affects seat availability for future bookings

Delete Airplane:
  - CASCADE: All flights deleted
  - CASCADE: All bookings/passengers deleted
```

### **One-to-Many (Has Many) Operations**

#### **Flight → Passengers (through Bookings)**
```
Flight.id ← Bookings.flight_id ← Passengers.booking_id

Query All Passengers on a Flight:
  - $flight->bookings()->with('passengers')
  - Loop through bookings, get passenger collection

Approve All Passengers on Flight:
  - Operator/Admin updates each passenger individually
  - System checks if all approved after each update

Delete Flight:
  - Find all bookings where flight_id = X
  - For each booking, delete all passengers
  - Delete all bookings
  - Delete flight
```

#### **User → Bookings**
```
User.id ← Bookings.user_id

Fetch User's Bookings:
  - $user->bookings()->with('flight', 'passengers')
  - Display on "My Flights" page

User Notifications:
  - $user->notifications
  - Display unread notifications on dashboard
```

#### **User → Passengers**
```
User.id ← Passengers.user_id

Check Unique Passport Per User:
  - Constraint: UNIQUE(user_id, passport_number)
  - Prevents: Same user booking same passport twice

Query User's Passengers:
  - $user->passengers
  - All passengers for this user across all bookings
```

### **Many-to-Many (Implicit)**

#### **User → Flights (through Bookings)**
```
Users ← Bookings → Flights

Query User's Flights:
  - $user->bookings()->with('flight')
  - Returns user's booked flights

Query Flight's Users:
  - $flight->bookings()->with('user')
  - Returns users who booked this flight
```

---

## User Workflows

### **Customer Workflow**

1. **Browse Flights**
   - Visit homepage (flights.index)
   - View all upcoming flights
   - Filter by origin, destination, dates, status
   - Search by flight number

2. **Book Flight**
   - Click "View Details" on flight
   - See seats layout from airplane config (rows × cols)
   - Select available seats (locked for 30 min)
   - Enter passenger details (name, passport)
   - Confirm booking
   - Booking created with status 'confirmed'

3. **Wait for Approval**
   - View booking on "My Flights" page
   - See "Pending Approval" status
   - Check notifications for updates

4. **Receive Ticket**
   - Once admin/operator approves ALL passengers
   - System sends email with ticket (PDF)
   - Can download ticket from booking page

5. **Manage Account**
   - Forgot password: Request OTP, reset via email
   - View my bookings and passenger details
   - Track countdown to departure on "My Flights"

---

### **Operator Workflow**

1. **Login**
   - Email + password
   - Redirected to operator dashboard

2. **Review Passengers**
   - Dashboard shows all flights with bookings
   - See passenger list per flight
   - Status: pending (no status yet), approved, disapproved

3. **Approve/Disapprove Passengers**
   - For each passenger: Select approve or disapprove
   - Approve: Marks approved, checks if all approved → sends ticket email
   - Disapprove: Marks disapproved, releases seat

4. **Update Flight Status**
   - Change flight status: scheduled → delayed → departed → arrived
   - Can cancel flight: Updates all bookings to cancelled, notifies users

---

### **Admin Workflow**

1. **Login**
   - Email + password as admin
   - Redirected to admin dashboard (tabbed interface)

2. **Manage Users**
   - Create new users (customer, operator, admin)
   - View all users
   - Delete users (cascades to bookings/passengers)

3. **Manage Airplanes**
   - Create airplanes: Model, tail number, seat rows/cols
   - Edit airplane configuration
   - Delete airplanes (cascades to flights)

4. **Manage Flights**
   - Create flights: Assign airplane, route, times, price
   - Edit flight details
   - Change flight status
   - Delete flights (cascades bookings/passengers)

5. **Approve Passengers**
   - Same as operator: Approve/disapprove passengers
   - Trigger ticket email when all approved

6. **Tab Navigation**
   - Switch between "Flights & Passengers", "Create Flight", "Manage Users", "Manage Airplanes"
   - All logic remains, just separated UI

---

## Key Features

### **Seat Management**
- Seats locked in cache for 30 minutes during booking process
- Seat map stored as JSON in airplane: `{ rows: 10, cols: 6 }`
- Seats released if:
  - Customer completes booking (seats taken)
  - Customer abandons (30-min timeout)
  - Admin/operator disapproves passenger

### **Ticket Generation & Email**
- Ticket sent only after ALL passengers approved
- Uses Dompdf to generate PDF ticket from Blade template
- Email contains: Flight info, passenger list, seat assignments, booking reference
- Sent to booking owner's email

### **OTP-Based Password Reset**
- 6-digit OTP generated randomly
- Stored with 10-minute expiration
- One active OTP per email (new requests delete old)
- Email validation required
- Session persists email for reset form

### **Real-Time Departure Countdown**
- JavaScript updates on My Flights page
- Shows: Days, hours, minutes, seconds until departure
- Switches to "Departed" after flight time passes
- Client-side calculation (no server polling)

### **Flight Search & Filtering**
- Search by: Flight number, origin, destination
- Filter by: Exact origin/destination, date range, status
- Pagination preserves filters via query strings
- Database queries optimized with Eloquent

### **Admin Dashboard Tabs**
- Flights & Passengers: View all flights and approve passengers
- Create Flight: Form to add new flights
- Manage Users: Create/delete users
- Manage Airplanes: CRUD airplanes
- Tab switching via JavaScript (no page reloads)

### **Role-Based Access Control**
- Customer: Browse, book, view bookings
- Operator: Approve passengers, manage flights
- Admin: Full CRUD on users, airplanes, flights, passengers
- Middleware + ensureAdmin/ensureOperator guards

### **Notifications**
- Created on: Booking, approval, disapproval, flight cancellation, ticket sent
- Displayed on dashboards
- Types: booking_confirmed, ticket_sent, passenger_disapproved, flight_canceled, etc.

### **Database Constraints**
- Foreign Keys with CASCADE on delete
- Composite unique constraint: (user_id, passport_number) on passengers
- Indexes on: email (users), flight_number, departure_time (flights), email (password_reset_otps)

---

## Summary

The Flight Management System provides a complete booking and passenger management solution with:
- **3 user roles** with separate workflows
- **Full CRUD** on users, airplanes, flights, bookings, passengers
- **Relational CRUD** with cascading deletes and constraints
- **Secure authentication** with hashed passwords and session management
- **OTP-based password reset** with expiring tokens
- **Ticket generation & email** on passenger approval
- **Real-time UI features** (countdown, tabs, filters)
- **Role-based access control** to protect operations

All workflows are audit-trailed via notifications and properly validated at each step.
