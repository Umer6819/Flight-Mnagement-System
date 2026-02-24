@extends('layouts.app')

@section('title', 'Booking Confirmation')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 to-slate-800 p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Success Alert -->
        <div class="mb-8 p-6 bg-green-50 border-l-4 border-green-600 rounded-lg shadow-lg">
            <div class="flex items-center gap-4">
                <div class="text-4xl text-green-600">✓</div>
                <div>
                    <h2 class="text-2xl font-bold text-green-900">Booking Confirmed!</h2>
                    <p class="text-green-700 mt-1">Your booking has been successfully completed</p>
                </div>
            </div>
        </div>

        <!-- Booking Details Card -->
        <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-8">Booking Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Booking Info -->
                <div class="space-y-4">
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">BOOKING REFERENCE</h3>
                        <p class="text-2xl font-bold text-blue-600">{{ str_pad($booking->id, 8, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">FLIGHT NUMBER</h3>
                        <p class="text-xl font-bold text-gray-800">{{ $booking->flight->flight_number }}</p>
                    </div>
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">STATUS</h3>
                        <p class="text-lg font-semibold">
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full">{{ ucfirst($booking->booking_status) }}</span>
                        </p>
                    </div>
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">PAYMENT STATUS</h3>
                        <p class="text-lg font-semibold">
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full">{{ ucfirst($booking->payment_status) }}</span>
                        </p>
                    </div>
                </div>

                <!-- Flight Info -->
                <div class="space-y-4">
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">ROUTE</h3>
                        <p class="text-xl font-bold text-gray-800">{{ $booking->flight->origin }} → {{ $booking->flight->destination }}</p>
                    </div>
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">DEPARTURE</h3>
                        <p class="text-lg font-semibold text-gray-800">{{ $booking->flight->departure_time->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">ARRIVAL</h3>
                        <p class="text-lg font-semibold text-gray-800">{{ $booking->flight->arrival_time->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="pb-4 border-b border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-600 mb-1">AIRCRAFT</h3>
                        <p class="text-lg font-semibold text-gray-800">{{ $booking->flight->airplane->model }}</p>
                    </div>
                </div>
            </div>

            <!-- Passengers Section -->
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Passengers</h3>
                <div class="space-y-3">
                    @foreach ($passengers as $index => $passenger)
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200 flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $passenger->name }}</p>
                                <p class="text-sm text-gray-600">Passport: {{ $passenger->passport_number }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-600 mb-1">Seat</p>
                                <p class="text-xl font-bold text-blue-600">{{ $passenger->seat_label }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pricing Summary -->
            <div class="bg-gradient-to-r from-green-50 to-green-100 border border-green-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-green-900 mb-4">Pricing Summary</h3>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-700">Base Price per Seat:</span>
                        <span class="font-semibold">${{ number_format($booking->flight->base_price, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700">Number of Seats:</span>
                        <span class="font-semibold">{{ $passengers->count() }}</span>
                    </div>
                    <div class="border-t border-green-300 pt-2 flex justify-between text-lg">
                        <span class="font-semibold text-green-900">Total Amount:</span>
                        <span class="font-bold text-green-600">${{ number_format($booking->flight->base_price * $passengers->count(), 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-blue-900 mb-3">Next Steps</h3>
            <ol class="list-decimal list-inside text-blue-800 space-y-2">
                <li>A confirmation email will be sent to {{ Auth::user()->email }}</li>
                <li>Please proceed to payment to complete your booking</li>
                <li>You will receive your e-tickets within 24 hours</li>
                <li>Keep your booking reference number safe</li>
            </ol>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4 flex-col md:flex-row">
            <a href="{{ route('flights.index') }}" class="px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-semibold rounded-lg transition text-center">
                Browse More Flights
            </a>
        </div>

        <!-- Booking Ticket -->
        <div class="mt-8 bg-white rounded-lg shadow-lg p-8 border-l-4 border-blue-600">
            <div class="text-center">
                <p class="text-sm text-gray-600 mb-2">✈️ ELECTRONIC TICKET</p>
                <div class="py-4 border-y border-gray-300 my-4">
                    <p class="text-3xl font-bold tracking-wider">{{ str_pad($booking->id, 8, '0', STR_PAD_LEFT) }}</p>
                </div>
                <p class="text-sm text-gray-600 mt-4">
                    This booking will be converted to an e-ticket upon payment confirmation.<br>
                    Check your email for detailed information.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
