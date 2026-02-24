<?php

namespace App\Http\Controllers;

use App\Models\booking;
use App\Models\flight;
use App\Models\passenger;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketMail;

class BookingController extends Controller
{
    /**
     * Display seat selection page for a flight
     */
    public function selectSeats($flightId)
    {
        $flight = flight::with('airplane')->findOrFail($flightId);
        // seat_map may be stored as array (cast) or as JSON string from older seeds
        $seatMap = $flight->airplane->seat_map;
        if (is_string($seatMap)) {
            $seatMap = json_decode($seatMap, true) ?: [];
        }

        // If seat_map is missing or doesn't contain seats, generate a default map (10x6 A-F)
        if (empty($seatMap) || empty($seatMap['seats'])) {
            $rows = $seatMap['rows'] ?? 10;
            $cols = $seatMap['cols'] ?? 6;
            $seatMap = [
                'rows' => $rows,
                'cols' => $cols,
                'seats' => $this->generateSeats($rows, $cols),
            ];
        }
        
        // Get already booked seats (passengers with pending or approved status)
        // Seats are considered booked until they are disapproved
        $bookedSeats = passenger::whereIn('status', ['pending', 'approved'])
            ->whereHas('booking', function ($query) use ($flightId) {
                $query->where('flight_id', $flightId)
                    ->where('booking_status', 'confirmed');
            })
            ->pluck('seat_label')
            ->toArray();

        // Get locked seats from Cache
        $lockedSeats = [];
        foreach ($seatMap['seats'] ?? [] as $seat) {
            $lockKey = "flight_{$flightId}_seat_{$seat['id']}_locked";
            if (Cache::has($lockKey)) {
                $lockedSeats[] = $seat['id'];
            }
        }

        return view('bookings.select-seats', compact('flight', 'seatMap', 'bookedSeats', 'lockedSeats'));
    }

    /**
     * Generate default seat map (rows x cols, letters A-F)
     */
    private function generateSeats(int $rows = 10, int $cols = 6): array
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
        return $seats;
    }

    /**
     * Lock selected seats in Cache
     */
    public function lockSeats(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'seats' => 'required|array|min:1',
            'seats.*' => 'required|string',
        ]);

        $userId = Auth::id();
        $flightId = $request->flight_id;
        $selectedSeats = $request->seats;

        // Check if any seats are already locked
        foreach ($selectedSeats as $seatId) {
            $lockKey = "flight_{$flightId}_seat_{$seatId}_locked";
            if (Cache::has($lockKey)) {
                return response()->json(['error' => "Seat {$seatId} is already locked by another user"], 409);
            }
        }

        // Lock all selected seats for this user (10 minute TTL = 600 seconds)
        foreach ($selectedSeats as $seatId) {
            $lockKey = "flight_{$flightId}_seat_{$seatId}_locked";
            Cache::put($lockKey, $userId, 600); // 600 seconds = 10 minutes
        }

        // Store seat selection in session
        session(["booking_seats_{$flightId}" => $selectedSeats]);

        return response()->json(['success' => true, 'redirect' => route('booking.form', $flightId)]);
    }

    /**
     * Display booking form with passenger registration fields
     */
    public function showForm($flightId)
    {
        $flight = flight::with('airplane')->findOrFail($flightId);
        $selectedSeats = session("booking_seats_{$flightId}", []);

        if (empty($selectedSeats)) {
            return redirect()->route('booking.selectSeats', $flightId)
                ->withErrors('Please select seats first');
        }

        $user = Auth::user();
        
        return view('bookings.booking-form', compact('flight', 'selectedSeats', 'user'));
    }

    /**
     * Store booking with passenger details
     */
    public function store(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'passengers' => 'required|array|min:1',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.passport_number' => 'required|string|unique:passengers,passport_number',
            'passengers.*.seat_label' => 'required|string',
        ]);

        $userId = Auth::id();
        $flightId = $request->flight_id;
        $passengers = $request->passengers;
        $selectedSeats = session("booking_seats_{$flightId}", []);

        try {
            // Create booking
            $booking = booking::create([
                'user_id' => $userId,
                'flight_id' => $flightId,
                'booking_status' => 'confirmed',
            ]);

            // Create passenger records
            foreach ($passengers as $passengerData) {
                passenger::create([
                    'user_id' => $userId,
                    'booking_id' => $booking->id,
                    'name' => $passengerData['name'],
                    'passport_number' => $passengerData['passport_number'],
                    'seat_label' => $passengerData['seat_label'],
                    'seat_class' => 'economy', // Default class, can be updated
                ]);

                // Remove seat lock from Cache
                $lockKey = "flight_{$flightId}_seat_{$passengerData['seat_label']}_locked";
                Cache::forget($lockKey);
            }

            // Clear session booking data
            session()->forget("booking_seats_{$flightId}");

            // Create notification for booking confirmation (pending approval)
            UserNotification::create([
                'user_id' => $userId,
                'type' => 'booking_confirmed',
                'message' => "Your booking #{$booking->id} has been confirmed and is pending approval. You will receive your ticket via email once all passengers are approved.",
            ]);

            return redirect()->route('booking.confirmation', $booking->id)
                ->with('success', 'Booking confirmed successfully!');
        } catch (\Exception $e) {
            // Release all locks on error
            foreach ($selectedSeats as $seatId) {
                $lockKey = "flight_{$flightId}_seat_{$seatId}_locked";
                Cache::forget($lockKey);
            }
            return back()->withErrors('Error creating booking: ' . $e->getMessage());
        }
    }

    /**
     * Display booking confirmation
     */
    public function confirmation($bookingId)
    {
        $booking = booking::with(['flight', 'flight.airplane'])->findOrFail($bookingId);
        $passengers = passenger::where('booking_id', $bookingId)->get();

        return view('bookings.confirmation', compact('booking', 'passengers'));
    }

    /**
     * Allow user to download ticket (only when passengers are approved)
     */
    public function downloadTicket($bookingId)
    {
        $booking = booking::with(['flight', 'flight.airplane', 'passengers'])->findOrFail($bookingId);

        // Ensure current user owns this booking
        if (Auth::id() !== $booking->user_id) {
            abort(403, 'Unauthorized');
        }

        $passengers = $booking->passengers;

        // Require all passengers to be approved by operator before downloading
        if ($passengers->isEmpty() || $passengers->where('status', 'approved')->count() !== $passengers->count()) {
            return redirect()->back()->withErrors('All passengers must be approved by the operator before downloading tickets.');
        }

        // Render ticket view
        $content = view('bookings.ticket', compact('booking', 'passengers'))->render();
        $filenameBase = 'ticket_' . $booking->id;

        // If Dompdf is available, generate a PDF and return it
        if (class_exists('\Dompdf\\Dompdf')) {
            try {
                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($content);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();
                $pdfOutput = $dompdf->output();

                return response($pdfOutput, 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $filenameBase . '.pdf"',
                ]);
            } catch (\Exception $e) {
                // Fallback to HTML download if PDF generation fails
                return response()->streamDownload(function () use ($content) {
                    echo $content;
                }, $filenameBase . '.html', ['Content-Type' => 'text/html']);
            }
        }

        // Dompdf is not installed -> inform user how to install it
        // Fallback: provide HTML download and a helpful message
        session()->flash('error', 'PDF generation library not installed. Install "dompdf/dompdf" via composer to enable PDF tickets: composer require dompdf/dompdf');
        return response()->streamDownload(function () use ($content) {
            echo $content;
        }, $filenameBase . '.html', ['Content-Type' => 'text/html']);
    }
}
