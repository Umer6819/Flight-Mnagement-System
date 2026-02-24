@extends('layouts.app')

@section('title', 'Booking Form - ' . $flight->flight_number)

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 to-slate-800 p-8">
    <div class="max-w-4xl mx-auto">
        <!-- Flight Info Header -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2">FLIGHT NUMBER</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ $flight->flight_number }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-gray-600 mb-2">ROUTE</h3>
                    <p class="text-xl font-bold text-gray-800">{{ $flight->origin }} → {{ $flight->destination }}</p>
                </div>
            </div>
        </div>

        <!-- Selected Seats Summary -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <h3 class="text-lg font-semibold text-blue-900 mb-3">Selected Seats</h3>
            <div class="flex flex-wrap gap-2">
                @foreach ($selectedSeats as $seat)
                    <span class="px-3 py-1 bg-green-100 border border-green-500 text-green-800 rounded text-sm font-semibold">{{ $seat }}</span>
                @endforeach
            </div>
        </div>

        <!-- Booking Form -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">Passenger Registration</h2>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <h3 class="text-red-800 font-semibold mb-2">Errors:</h3>
                    <ul class="list-disc list-inside text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST" id="bookingForm" class="space-y-8">
                @csrf
                <input type="hidden" name="flight_id" value="{{ $flight->id }}">

                <!-- Passenger Forms -->
                <div id="passengersContainer" class="space-y-6">
                    @foreach ($selectedSeats as $index => $seat)
                        <div class="border border-gray-200 rounded-lg p-6 bg-gray-50">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Passenger {{ $index + 1 }} - Seat {{ $seat }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Passenger Name -->
                                <div>
                                    <label for="passenger_name_{{ $index }}" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Full Name <span class="text-red-500">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        id="passenger_name_{{ $index }}" 
                                        name="passengers[{{ $index }}][name]" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Enter full name"
                                        required
                                        value="{{ old('passengers.' . $index . '.name') }}"
                                    >
                                    @error('passengers.' . $index . '.name')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Passport Number -->
                                <div>
                                    <label for="passport_{{ $index }}" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Passport Number <span class="text-red-500">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        id="passport_{{ $index }}" 
                                        name="passengers[{{ $index }}][passport_number]" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        placeholder="Enter passport number"
                                        required
                                        value="{{ old('passengers.' . $index . '.passport_number') }}"
                                    >
                                    @error('passengers.' . $index . '.passport_number')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Hidden Seat Label -->
                            <input 
                                type="hidden" 
                                name="passengers[{{ $index }}][seat_label]" 
                                value="{{ $seat }}"
                            >
                        </div>
                    @endforeach
                </div>

                <!-- Pricing Summary -->
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">Pricing Summary</h3>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-700">Base Price per Seat:</span>
                            <span class="font-semibold">${{ number_format($flight->base_price, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">Number of Seats:</span>
                            <span class="font-semibold">{{ count($selectedSeats) }}</span>
                        </div>
                        <div class="border-t border-blue-300 pt-2 flex justify-between text-lg">
                            <span class="font-semibold text-blue-900">Total Amount:</span>
                            <span class="font-bold text-blue-600">${{ number_format($flight->base_price * count($selectedSeats), 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('booking.selectSeats', $flight->id) }}" class="px-6 py-3 bg-gray-400 hover:bg-gray-500 text-white font-semibold rounded-lg transition">
                        Back to Seat Selection
                    </a>
                    <button type="submit" class="px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition flex-1">
                        Confirm Booking
                    </button>
                </div>
            </form>
        </div>

        <!-- Important Notes -->
        <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-yellow-900 mb-2">Important Notes:</h3>
            <ul class="list-disc list-inside text-yellow-800 space-y-1">
                <li>Your selected seats are locked for 10 minutes</li>
                <li>Passenger names and passport numbers must be entered accurately</li>
                <li>Passport numbers must be unique and valid</li>
                <li>Complete your booking within the time limit to secure your seats</li>
            </ul>
        </div>
    </div>
</div>
@endsection
