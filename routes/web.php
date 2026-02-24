<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\BookingController;

Route::get('/loginpage', [UserController::class, 'showLoginForm'])->name('login.page');   
Route::post('/login', [UserController::class, 'login'])->name('login');
Route::get('/register', [UserController::class, 'showRegistrationForm'])->name('register.page');
Route::post('/register', [UserController::class, 'register'])->name('register');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// Password Reset routes
Route::get('/forgot-password', [UserController::class, 'showForgotPasswordForm'])->name('password.forgot');
Route::post('/forgot-password', [UserController::class, 'sendResetOTP'])->name('password.send-otp');
Route::get('/reset-password', [UserController::class, 'showResetPasswordForm'])->name('password.verify-otp');
Route::post('/reset-password', [UserController::class, 'resetPassword'])->name('password.reset');

Route::get('/', [FlightController::class, 'index'])->name('flights.index');
Route::get('/flights/{flight}', [FlightController::class, 'show'])->name('flights.show');

// Booking routes (protected by auth middleware)
Route::middleware('auth')->group(function () {
    Route::get('/booking/select-seats/{flight}', [BookingController::class, 'selectSeats'])->name('booking.selectSeats');
    Route::post('/booking/lock-seats', [BookingController::class, 'lockSeats'])->name('booking.lockSeats');
    Route::get('/booking/form/{flight}', [BookingController::class, 'showForm'])->name('booking.form');
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/confirmation/{booking}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
    Route::get('/booking/{booking}/ticket', [BookingController::class, 'downloadTicket'])->name('booking.downloadTicket');
    Route::get('/my-flights', [FlightController::class, 'myFlights'])->name('bookings.myFlights');
    // Operator routes
    Route::get('/operator/dashboard', [App\Http\Controllers\OperatorController::class, 'index'])->name('operator.dashboard');
    Route::post('/operator/flight/{flight}/status', [App\Http\Controllers\OperatorController::class, 'updateFlightStatus'])->name('operator.flight.updateStatus');
    Route::post('/operator/passenger/{passenger}/status', [App\Http\Controllers\OperatorController::class, 'updatePassengerStatus'])->name('operator.passenger.updateStatus');
    // Admin routes (admins have full operator capabilities + user/airplane/flight management)
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/user/create', [App\Http\Controllers\AdminController::class, 'createUser'])->name('admin.user.create');
    Route::post('/admin/user/{user}/delete', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.user.delete');

    Route::post('/admin/airplane/create', [App\Http\Controllers\AdminController::class, 'createAirplane'])->name('admin.airplane.create');
    Route::post('/admin/airplane/{airplane}/update', [App\Http\Controllers\AdminController::class, 'updateAirplane'])->name('admin.airplane.update');
    Route::post('/admin/airplane/{airplane}/delete', [App\Http\Controllers\AdminController::class, 'deleteAirplane'])->name('admin.airplane.delete');

    Route::post('/admin/flight/create', [App\Http\Controllers\AdminController::class, 'createFlight'])->name('admin.flight.create');
    Route::post('/admin/flight/{flight}/delete', [App\Http\Controllers\AdminController::class, 'deleteFlight'])->name('admin.flight.delete');
    Route::post('/admin/flight/{flight}/update', [App\Http\Controllers\AdminController::class, 'updateFlight'])->name('admin.flight.update');

    Route::post('/admin/flight/{flight}/status', [App\Http\Controllers\AdminController::class, 'updateFlightStatus'])->name('admin.flight.updateStatus');
    Route::post('/admin/passenger/{passenger}/status', [App\Http\Controllers\AdminController::class, 'updatePassengerStatus'])->name('admin.passenger.updateStatus');
});