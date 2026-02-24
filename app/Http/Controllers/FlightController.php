<?php

namespace App\Http\Controllers;

use App\Models\flight;
use App\Models\booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FlightController extends Controller
{
    /**
     * Display upcoming flights (departure time in the future)
     */
    public function index(Request $request)
    {
        $query = flight::query()
            ->where('departure_time', '>', now());

        // Text search for flight number, origin, destination
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('flight_number', 'like', "%{$q}%")
                    ->orWhere('origin', 'like', "%{$q}%")
                    ->orWhere('destination', 'like', "%{$q}%");
            });
        }

        // Filter by origin
        if ($request->filled('origin')) {
            $query->where('origin', 'like', "%{$request->origin}%");
        }

        // Filter by destination
        if ($request->filled('destination')) {
            $query->where('destination', 'like', "%{$request->destination}%");
        }

        // Departure date range filters
        if ($request->filled('depart_from')) {
            $query->whereDate('departure_time', '>=', $request->depart_from);
        }
        if ($request->filled('depart_to')) {
            $query->whereDate('departure_time', '<=', $request->depart_to);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $flights = $query
            ->orderBy('departure_time', 'asc')
            ->paginate(10)
            ->appends($request->query());
        
        return view('flights.index', [
            'flights' => $flights,
            'filters' => $request->only(['q','origin','destination','depart_from','depart_to','status']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(flight $flight)
    {
        return view('flights.show', compact('flight'));
    }

    /**
     * Display user's booked flights
     */
    public function myFlights()
    {
        $userId = Auth::id();
        $bookings = booking::where('user_id', $userId)
                           ->with(['flight', 'flight.airplane'])
                           ->orderBy('created_at', 'desc')
                           ->paginate(10);

        return view('flights.my-flights', compact('bookings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(flight $flight)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, flight $flight)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(flight $flight)
    {
        //
    }
}
