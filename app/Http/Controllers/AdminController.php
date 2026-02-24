<?php

namespace App\Http\Controllers;

use App\Models\user;
use App\Models\flight;
use App\Models\airplane;
use App\Models\booking;
use App\Models\passenger;
use App\Models\UserNotification;
use App\Mail\TicketMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function ensureAdmin()
    {
        $user = Auth::user();
        if (!$user || ($user->userType ?? null) !== 'admin') {
            abort(403, 'Unauthorized');
        }
    }

    /**
     * Generate seat map from rows and columns
     */
    private function generateSeatMap(int $rows, int $cols): array
    {
        $seats = [];
        $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        for ($row = 1; $row <= $rows; $row++) {
            for ($col = 0; $col < $cols; $col++) {
                $label = $row . ($letters[$col] ?? chr(65 + $col));
                $seats[] = [
                    'id' => $label,
                    'label' => $label,
                    'row' => $row,
                    'number' => $letters[$col] ?? chr(65 + $col),
                    'available' => true,
                ];
            }
        }
        return [
            'rows' => $rows,
            'cols' => $cols,
            'seats' => $seats,
        ];
    }

    public function index()
    {
        $this->ensureAdmin();

        $flights = flight::with(['bookings.passengers', 'airplane'])->orderBy('departure_time', 'asc')->get();
        $users = user::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('flights', 'users'));
    }

    // User management
    public function createUser(Request $request)
    {
        $this->ensureAdmin();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'userType' => 'required|in:customer,operator,admin',
        ]);

        $u = user::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'userType' => $request->userType,
        ]);

        return redirect()->back()->with('success', 'User created successfully');
    }

    public function deleteUser($userId)
    {
        $this->ensureAdmin();
        $u = user::findOrFail($userId);
        $u->delete();
        return redirect()->back()->with('success', 'User deleted');
    }

    // Airplane management
    public function createAirplane(Request $request)
    {
        $this->ensureAdmin();
        $request->validate([
            'model' => 'required|string',
            'tail_number' => 'required|integer|unique:airplanes,tail_number',
            'rows' => 'required|integer|min:1',
            'cols' => 'required|integer|min:1',
        ]);
        $seatMap = $this->generateSeatMap($request->rows, $request->cols);
        airplane::create([
            'model' => $request->model,
            'tail_number' => $request->tail_number,
            'seat_map' => $seatMap,
        ]);
        return redirect()->back()->with('success', 'Airplane added');
    }

    public function deleteAirplane($airplaneId)
    {
        $this->ensureAdmin();
        $a = airplane::findOrFail($airplaneId);
        $a->delete();
        return redirect()->back()->with('success', 'Airplane deleted');
    }

    public function updateAirplane(Request $request, $airplaneId)
    {
        $this->ensureAdmin();
        $request->validate([
            'model' => 'required|string',
            'tail_number' => 'required|integer|unique:airplanes,tail_number,' . $airplaneId,
            'rows' => 'required|integer|min:1',
            'cols' => 'required|integer|min:1',
        ]);
        $a = airplane::findOrFail($airplaneId);
        $a->model = $request->model;
        $a->tail_number = $request->tail_number;
        $a->seat_map = $this->generateSeatMap($request->rows, $request->cols);
        $a->save();
        return redirect()->back()->with('success', 'Airplane updated');
    }

    // Flight management
    public function createFlight(Request $request)
    {
        $this->ensureAdmin();
        $request->validate([
            'flight_number' => 'required|string|unique:flights,flight_number',
            'airplane_id' => 'required|exists:airplanes,id',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date',
            'base_price' => 'required|numeric',
        ]);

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

        return redirect()->back()->with('success', 'Flight created');
    }

    public function deleteFlight($flightId)
    {
        $this->ensureAdmin();
        $f = flight::findOrFail($flightId);
        // Cancel bookings and notify passengers before deletion
        foreach ($f->bookings()->where('booking_status', 'confirmed')->get() as $booking) {
            $booking->booking_status = 'cancelled';
            $booking->save();
            foreach ($booking->passengers as $p) {
                $seat = $p->seat_label;
                $p->seat_label = null;
                $p->save();
                if ($seat) {
                    Cache::forget("flight_{$f->id}_seat_{$seat}_locked");
                }
                UserNotification::create([
                    'user_id' => $p->user_id,
                    'type' => 'flight_deleted',
                    'message' => "Your flight ({$f->flight_number}) was removed by admin. Your seat has been released.",
                ]);
            }
        }
        $f->delete();
        return redirect()->back()->with('success', 'Flight deleted');
    }

    // Reuse operator passenger status update logic for admin
    public function updatePassengerStatus(Request $request, $passengerId)
    {
        $this->ensureAdmin();
        $request->validate([
            'status' => 'required|in:approved,disapproved',
        ]);
        $passenger = passenger::findOrFail($passengerId);
        $seat = $passenger->seat_label;
        $passenger->status = $request->status;
        if ($request->status === 'disapproved') {
            $passenger->seat_label = null;
            $passenger->save();
            if ($seat) Cache::forget("flight_{$passenger->booking->flight_id}_seat_{$seat}_locked");
            UserNotification::create([
                'user_id' => $passenger->user_id,
                'type' => 'passenger_disapproved',
                'message' => "Your seat (" . ($seat ?? 'N/A') . ") for booking #{$passenger->booking_id} has been disapproved by admin. Please contact support.",
            ]);
        } else {
            $passenger->save();

            // After approving a passenger, check if entire booking is approved -> send ticket email
            try {
                $booking = $passenger->booking()->with('passengers', 'user', 'flight', 'flight.airplane')->first();
                if ($booking) {
                    $all = $booking->passengers;
                    if ($all->count() > 0 && $all->where('status', 'approved')->count() === $all->count()) {
                        // send ticket email to booking owner
                        if ($booking->user && $booking->user->email) {
                            Mail::to($booking->user->email)->send(new TicketMail($booking));
                            UserNotification::create([
                                'user_id' => $booking->user->id,
                                'type' => 'ticket_sent',
                                'message' => "Your ticket for booking #{$booking->id} has been emailed to you.",
                            ]);
                        }
                    }
                }
            } catch (\Exception $e) {
                // log or ignore for now; do not break admin flow
            }
        }

        return redirect()->back()->with('success', 'Passenger status updated');
    }

    // Reuse operator flight status update for admin
    public function updateFlightStatus(Request $request, $flightId)
    {
        $this->ensureAdmin();
        $request->validate(['status' => 'required|string']);
        $flight = flight::with('bookings.passengers')->findOrFail($flightId);
        $flight->status = $request->status;
        $flight->save();
        if (in_array(strtolower($request->status), ['canceled', 'cancelled'])) {
            foreach ($flight->bookings()->where('booking_status', 'confirmed')->get() as $booking) {
                $booking->booking_status = 'cancelled';
                $booking->save();
                foreach ($booking->passengers as $p) {
                    $seat = $p->seat_label;
                    $p->seat_label = null;
                    $p->save();
                    if ($seat) Cache::forget("flight_{$flight->id}_seat_{$seat}_locked");
                    UserNotification::create([
                        'user_id' => $p->user_id,
                        'type' => 'flight_canceled',
                        'message' => "Your flight ({$flight->flight_number}) has been canceled by admin. Your seat has been released.",
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Flight status updated');
    }

    /**
     * Update flight details (time, airplane, route, price). Notify passengers of changes.
     */
    public function updateFlight(Request $request, $flightId)
    {
        $this->ensureAdmin();

        $request->validate([
            'flight_number' => 'required|string|unique:flights,flight_number,' . $flightId,
            'airplane_id' => 'required|exists:airplanes,id',
            'origin' => 'required|string',
            'destination' => 'required|string',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date',
            'base_price' => 'required|numeric',
        ]);

        $flight = flight::with('bookings.passengers')->findOrFail($flightId);

        $old = [
            'airplane_id' => $flight->airplane_id,
            'departure_time' => $flight->departure_time,
            'arrival_time' => $flight->arrival_time,
            'origin' => $flight->origin,
            'destination' => $flight->destination,
            'base_price' => $flight->base_price,
        ];

        $flight->flight_number = $request->flight_number;
        $flight->airplane_id = $request->airplane_id;
        $flight->origin = $request->origin;
        $flight->destination = $request->destination;
        $flight->departure_time = $request->departure_time;
        $flight->arrival_time = $request->arrival_time;
        $flight->base_price = $request->base_price;
        $flight->save();

        $changes = [];
        if ($old['airplane_id'] != $request->airplane_id) {
            $changes[] = 'airplane';
        }
        if ($old['departure_time']->format('Y-m-d H:i:s') != date('Y-m-d H:i:s', strtotime($request->departure_time))) {
            $changes[] = 'departure_time';
        }
        if ($old['arrival_time']->format('Y-m-d H:i:s') != date('Y-m-d H:i:s', strtotime($request->arrival_time))) {
            $changes[] = 'arrival_time';
        }
        if ($old['origin'] != $request->origin || $old['destination'] != $request->destination) {
            $changes[] = 'route';
        }
        if ($old['base_price'] != $request->base_price) {
            $changes[] = 'price';
        }

        // Notify passengers and, if airplane changed, release seats
        foreach ($flight->bookings()->where('booking_status', 'confirmed')->get() as $booking) {
            foreach ($booking->passengers as $p) {
                $msgParts = [];
                if (in_array('airplane', $changes)) {
                    $seat = $p->seat_label;
                    $p->seat_label = null;
                    $p->status = 'pending';
                    $p->save();
                    if ($seat) Cache::forget("flight_{$flight->id}_seat_{$seat}_locked");
                    $msgParts[] = 'airplane has changed; your seat was released';
                }
                if (in_array('departure_time', $changes)) {
                    $msgParts[] = 'departure time changed to ' . $flight->departure_time->format('M d, Y h:i A');
                }
                if (in_array('arrival_time', $changes)) {
                    $msgParts[] = 'arrival time changed to ' . $flight->arrival_time->format('M d, Y h:i A');
                }
                if (in_array('route', $changes)) {
                    $msgParts[] = 'route updated to ' . $flight->origin . ' → ' . $flight->destination;
                }
                if (in_array('price', $changes)) {
                    $msgParts[] = 'price updated';
                }

                if (!empty($msgParts)) {
                    UserNotification::create([
                        'user_id' => $p->user_id,
                        'type' => 'flight_updated',
                        'message' => 'Your flight (' . $flight->flight_number . ') has been updated: ' . implode('; ', $msgParts),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Flight updated and passengers notified');
    }
}
