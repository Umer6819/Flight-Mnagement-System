<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Flight Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Back to Login -->
        <div class="mb-4">
            <a href="{{ route('login.page') }}" class="text-blue-600 hover:text-blue-800 flex items-center text-sm font-semibold">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Login
            </a>
        </div>

        <!-- Reset Password Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-6">
                <div class="inline-block p-3 bg-green-100 rounded-full mb-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Reset Password</h2>
                <p class="text-gray-600 mt-2">Enter the OTP sent to your email and create a new password.</p>
            </div>

            @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <p class="text-sm">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <p class="text-sm font-semibold">{{ session('success') }}</p>
            </div>
            @endif

            <form action="{{ route('password.reset') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email (readonly) -->
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-2">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ session('email') ?? old('email') }}"
                        readonly
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50"
                    >
                </div>

                <!-- OTP -->
                <div>
                    <label for="otp" class="block text-gray-700 font-semibold mb-2">Enter OTP</label>
                    <input 
                        type="text" 
                        id="otp" 
                        name="otp" 
                        value="{{ old('otp') }}"
                        required
                        maxlength="6"
                        pattern="[0-9]{6}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition text-center text-2xl tracking-widest font-bold"
                        placeholder="000000"
                    >
                    <p class="text-xs text-gray-500 mt-1">Enter the 6-digit OTP sent to your email</p>
                </div>

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-gray-700 font-semibold mb-2">New Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        minlength="6"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        placeholder="Enter new password (min 6 characters)"
                    >
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-gray-700 font-semibold mb-2">Confirm New Password</label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required
                        minlength="6"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition"
                        placeholder="Re-enter new password"
                    >
                </div>

                <!-- Submit Button -->
                <button 
                    type="submit" 
                    class="w-full bg-gradient-to-r from-green-600 to-blue-600 hover:from-green-700 hover:to-blue-700 text-white font-bold py-3 rounded-lg transition transform hover:scale-105 active:scale-95 duration-200"
                >
                    Reset Password
                </button>
            </form>

            <!-- Resend OTP -->
            <div class="mt-4 text-center">
                <p class="text-sm text-gray-600">
                    Didn't receive the OTP? 
                    <a href="{{ route('password.forgot') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Resend OTP</a>
                </p>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-6 text-center">
            <p class="text-gray-600 text-sm">
                Remember your password? 
                <a href="{{ route('login.page') }}" class="text-blue-600 hover:text-blue-800 font-semibold">Login here</a>
            </p>
        </div>
    </div>

</body>
</html>
