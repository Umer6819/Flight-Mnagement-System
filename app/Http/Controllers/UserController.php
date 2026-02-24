<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PasswordResetOTP;
use App\Mail\PasswordResetOTPMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    /**
     * Display login form
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Handle login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // If admin, redirect to admin dashboard; if operator, operator dashboard
            $user = Auth::user();
            if (isset($user->userType)) {
                $type = strtolower($user->userType);
                if ($type === 'admin') {
                    return redirect()->route('admin.dashboard')->with('success', 'Welcome back, admin!');
                }
                if ($type === 'operator') {
                    return redirect()->route('operator.dashboard')->with('success', 'Welcome back, operator!');
                }
            }

            return redirect()->route('flights.index')->with('success', 'Welcome back!');
        }

        return redirect()->route('login.page')->withErrors(['Invalid email or password']);
    }

    /**
     * Display registration form
     */
    public function showRegistrationForm()
    {
        return view('register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'userType' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('flights.index')->with('success', 'Registration successful! Welcome to our platform.');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login.page')->with('success', 'You have been logged out.');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm()
    {
        return view('forgot-password');
    }

    /**
     * Send OTP to email for password reset
     */
    public function sendResetOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $email = $request->email;
        
        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Delete any existing OTPs for this email
        PasswordResetOTP::where('email', $email)->delete();
        
        // Store OTP with 10 minute expiration
        PasswordResetOTP::create([
            'email' => $email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);
        
        // Send OTP email
        try {
            Mail::to($email)->send(new PasswordResetOTPMail($otp, $email));
            // Persist email to session for reset form
            session(['email' => $email]);
            return redirect()->route('password.verify-otp')->with('success', 'OTP has been sent to your email address.');
        } catch (\Exception $e) {
            return back()->withErrors(['Failed to send OTP. Please try again.']);
        }
    }

    /**
     * Show OTP verification and password reset form
     */
    public function showResetPasswordForm()
    {
        if (!session('email')) {
            return redirect()->route('password.forgot')->withErrors(['Please request a password reset first.']);
        }
        return view('reset-password');
    }

    /**
     * Verify OTP and reset password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $email = $request->email;
        $otp = $request->otp;

        // Find the OTP record
        $otpRecord = PasswordResetOTP::where('email', $email)
            ->where('otp', $otp)
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['Invalid OTP. Please try again.'])->withInput();
        }

        // Check if OTP has expired
        if ($otpRecord->expires_at < now()) {
            $otpRecord->delete();
            return back()->withErrors(['OTP has expired. Please request a new one.'])->withInput();
        }

        // Update user password
        $user = User::where('email', $email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete the OTP record
        $otpRecord->delete();

        // Clear session
        session()->forget('email');

        return redirect()->route('login.page')->with('success', 'Password has been reset successfully. Please login with your new password.');
    }

}
