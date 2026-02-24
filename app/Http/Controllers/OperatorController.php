<?php

namespace App\Http\Controllers;

use App\Models\flight;
use App\Models\booking;
use App\Models\passenger;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class OperatorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function ensureOperator()
    {
        $user = Auth::user();
        if (!$user || ($user->userType ?? $user->usertype ?? null) !== 'operator') {
            abort(403, 'Unauthorized');
        }
    }

    public function index()
    {
        $this->ensureOperator();

        // Load flights with bookings and passengers
        $flights = flight::with(['bookings.passengers', 'airplane'])->orderBy('departure_time', 'asc')->get();

        return view('operator.dashboard', compact('flights'));
    }

    /**
     * Update flight status (e.g., canceled) and notify users / release seats when canceled.
     */
    public function updateFlightStatus(Request $request, $flightId)
    {
        $this->ensureOperator();

        $request->validate([
            'status' => 'required|string',
        ]);

        $flight = flight::with('bookings.passengers')->findOrFail($flightId);
        $oldStatus = $flight->status;
        $flight->status = $request->status;
        $flight->save();

        // If flight canceled, mark bookings cancelled and notify users, release seats
        if (in_array(strtolower($request->status), ['canceled', 'cancelled'])) {
            foreach ($flight->bookings()->where('booking_status', 'confirmed')->get() as $booking) {
                $booking->booking_status = 'cancelled';
                $booking->save();

                foreach ($booking->passengers as $passenger) {
                    // release seat
                    $seat = $passenger->seat_label;
                    $passenger->seat_label = null;
                    $passenger->save();

                    // forget any cache lock
                    if ($seat) {
                        $lockKey = "flight_{$flight->id}_seat_{$seat}_locked";
                        Cache::forget($lockKey);
                    }

                    // notify passenger's user
                    UserNotification::create([
                        'user_id' => $passenger->user_id,
                        'type' => 'flight_canceled',
                        'message' => "Your flight ({$flight->flight_number}) has been canceled. Your seat has been released.",
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Flight status updated.');
    }

    /**
     * Approve or disapprove a passenger. If disapproved, release seat and notify user.
     */
    public function updatePassengerStatus(Request $request, $passengerId)
    {
        $this->ensureOperator();

        $request->validate([
            'status' => 'required|in:approved,disapproved',
        ]);

        $passenger = passenger::findOrFail($passengerId);
        $oldStatus = $passenger->status;
        $passenger->status = $request->status;

        // If disapproved, free seat and notify
        if ($request->status === 'disapproved') {
            $seat = $passenger->seat_label;
            $passenger->seat_label = null;
            $passenger->save();

            if ($seat) {
                $lockKey = "flight_{$passenger->booking->flight_id}_seat_{$seat}_locked";
                Cache::forget($lockKey);
            }

            UserNotification::create([
                'user_id' => $passenger->user_id,
                'type' => 'passenger_disapproved',
                'message' => "Your seat (" . ($seat ?? 'N/A') . ") for booking #{$passenger->booking_id} has been disapproved by the operator. Please contact support.",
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
                // log or ignore for now; do not break operator flow
            }
        }

        return redirect()->back()->with('success', 'Passenger status updated.');
    }
}
