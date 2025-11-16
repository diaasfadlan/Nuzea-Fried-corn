<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
            overflow: hidden;
            position: relative;
        }

        /* Background dengan gradient hijau dan kuning */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 50%, #9db83d 0%, #1a4d2e 50%, #0d2818 100%);
            z-index: -2;
            animation: backgroundPulse 8s ease-in-out infinite;
        }

        @keyframes backgroundPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.95;
            }
        }

        /* Efek blur kuning di kiri atas */
        body::after {
            content: '';
            position: absolute;
            top: -10%;
            left: -10%;
            width: 40%;
            height: 60%;
            background: radial-gradient(circle, rgba(157, 184, 61, 0.6) 0%, transparent 70%);
            filter: blur(80px);
            z-index: -1;
            animation: floatTopLeft 10s ease-in-out infinite;
        }

        @keyframes floatTopLeft {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(50px, 40px) scale(1.15);
            }
        }

        /* Efek blur kuning di kanan bawah */
        .blur-bottom-right {
            position: absolute;
            bottom: -10%;
            right: -10%;
            width: 40%;
            height: 60%;
            background: radial-gradient(circle, rgba(157, 184, 61, 0.6) 0%, transparent 70%);
            filter: blur(80px);
            z-index: -1;
            animation: floatBottomRight 12s ease-in-out infinite;
        }

        @keyframes floatBottomRight {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(-60px, -50px) scale(1.18);
            }
        }

        /* Animasi untuk form */
        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(30px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes slideInFromTop {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInScale {
            animation: fadeInScale 0.8s ease-out forwards;
        }

        .animate-slideInFromTop {
            animation: slideInFromTop 0.6s ease-out forwards;
        }

        /* Login container styling */
        .login-container {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 10;
        }

        /* Logo floating animation */
        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .logo-float {
            animation: logoFloat 3s ease-in-out infinite;
        }

        /* Input focus effect */
        .input-field {
            transition: all 0.3s ease;
        }

        .input-field:focus {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(68, 102, 56, 0.2);
        }

        /* Button hover effect */
        .btn-login {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-login:hover::before {
            width: 400px;
            height: 400px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(68, 102, 56, 0.4);
        }

        /* Shield icon pulse */
        @keyframes shieldPulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .shield-pulse {
            animation: shieldPulse 2s ease-in-out infinite;
        }

        /* Delay animations */
        .delay-100 { animation-delay: 0.1s; opacity: 0; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; }
        .delay-500 { animation-delay: 0.5s; opacity: 0; }
    </style>
</head>
<body>
    <!-- Blur effect bottom right -->
    <div class="blur-bottom-right"></div>

    <!-- Login Container -->
    <div class="login-container rounded-3xl p-10 w-full max-w-md animate-fadeInScale">
        
        <!-- Logo Section -->
        <div class="text-center mb-8 animate-slideInFromTop delay-100">
            <div class="logo-float mb-4">
                <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-20 w-auto mx-auto">
            </div>
            <h1 class="text-3xl font-bold text-[#1a4d2e] mb-2">Admin Panel</h1>
            <p class="text-gray-600">Nuzea Fried Corn</p>
            <div class="w-16 h-1 bg-gradient-to-r from-[#9db83d] to-[#f4d03f] mx-auto mt-3 rounded-full"></div>
        </div>

        <!-- Shield Icon -->
        <div class="text-center mb-6 animate-fadeInScale delay-200">
            <div class="shield-pulse inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-[#446638] to-[#2d4a26] rounded-full shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            <p class="text-sm text-gray-500 mt-3 font-semibold">Secure Admin Access</p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-6">
            @csrf

            <!-- Email Field -->
            <div class="animate-fadeInScale delay-300">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                        </svg>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="input-field w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#9db83d] focus:ring-2 focus:ring-[#9db83d]/20 outline-none transition-all"
                           placeholder="admin@nuzea.com">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Password Field -->
            <div class="animate-fadeInScale delay-400">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <input id="password" type="password" name="password" required
                           class="input-field w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#9db83d] focus:ring-2 focus:ring-[#9db83d]/20 outline-none transition-all"
                           placeholder="••••••••">
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-2 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login w-full bg-gradient-to-r from-[#446638] to-[#2d4a26] text-white py-4 rounded-xl font-bold text-lg shadow-xl relative overflow-hidden animate-fadeInScale delay-500">
                <span class="relative z-10 flex items-center justify-center space-x-2">
                    <span>Login to Dashboard</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </span>
            </button>
        </form>

        <!-- Footer -->
        <div class="mt-8 text-center text-sm text-gray-500 animate-fadeInScale delay-500">
            <p>🔒 Secure Admin Login</p>
            <p class="mt-1">© 2024 Nuzea Fried Corn. All rights reserved.</p>
        </div>

    </div>
</body>
</html>