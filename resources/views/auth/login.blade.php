<x-guest-layout>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
            overflow-x: hidden;
            position: relative;
            padding: 16px;
        }

        /* Background dengan gradient hijau dan kuning */
        body::before {
            content: '';
            position: fixed;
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
            position: fixed;
            top: -10%;
            left: -10%;
            width: 50%;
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
            25% {
                transform: translate(30px, 20px) scale(1.1);
            }
            50% {
                transform: translate(50px, 40px) scale(1.15);
            }
            75% {
                transform: translate(20px, 30px) scale(1.05);
            }
        }

        /* Blur kanan bawah */
        .blur-bottom-right {
            position: fixed;
            bottom: -10%;
            right: -10%;
            width: 50%;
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
            30% {
                transform: translate(-40px, -30px) scale(1.12);
            }
            60% {
                transform: translate(-60px, -50px) scale(1.18);
            }
            80% {
                transform: translate(-25px, -20px) scale(1.08);
            }
        }

        /* Container form */
        .login-container {
            background: rgba(26, 77, 46, 0.65);
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-radius: 20px;
            padding: 32px 24px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.4);
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            z-index: 10;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Label styling */
        .form-label {
            display: block;
            color: white;
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 8px;
            text-align: left;
        }

        /* Input styling */
        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: none;
            border-radius: 50px;
            background: rgba(157, 184, 61, 0.3);
            color: #1a4d2e;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
            margin-bottom: 16px;
        }

        .form-input::placeholder {
            color: rgba(26, 77, 46, 0.7);
        }

        .form-input:focus {
            background: rgba(157, 184, 61, 0.4);
            box-shadow: 0 0 15px rgba(157, 184, 61, 0.5);
        }

        /* Checkbox styling */
        .checkbox-container {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            gap: 10px;
        }

        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            cursor: pointer;
            accent-color: #9db83d;
            flex-shrink: 0;
        }

        .checkbox-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.85rem;
            cursor: pointer;
            line-height: 1.4;
        }

        /* Button styling */
        .submit-btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #9db83d 0%, #7a9630 100%);
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
            background: linear-gradient(135deg, #b0d144 0%, #8fb035 100%);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        /* Link styling */
        .link-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.85rem;
            text-align: center;
            margin-top: 16px;
            line-height: 1.5;
        }

        .link-text a {
            color: #f4d03f;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .link-text a:hover {
            color: #e8c547;
            text-decoration: underline;
        }

        /* Error messages */
        .error-message {
            color: #ff6b6b;
            font-size: 0.8rem;
            margin-top: -12px;
            margin-bottom: 12px;
            padding-left: 18px;
        }

        /* Status messages */
        .status-message {
            background: rgba(157, 184, 61, 0.3);
            color: white;
            padding: 12px 16px;
            border-radius: 50px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.85rem;
        }

        /* Logo besar di belakang form */
        .background-logo {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1;
            opacity: 0.15;
            pointer-events: none;
            animation: logoBreath 8s ease-in-out infinite;
        }

        @keyframes logoBreath {
            0%, 100% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.15;
            }
            50% {
                transform: translate(-50%, -50%) scale(1.05);
                opacity: 0.2;
            }
        }

        .logo-bg-large {
            background: linear-gradient(135deg, #f4d03f 0%, #e8c547 100%);
            padding: 40px 120px 30px 120px;
            border-radius: 300px;
            box-shadow: 0 20px 80px rgba(0, 0, 0, 0.3);
            display: inline-block;
        }

        .logo-text-large {
            font-size: 8rem;
            font-weight: bold;
            font-style: italic;
            color: #1a4d2e;
            text-shadow: 6px 6px 0px rgba(255, 255, 255, 0.4),
                         -3px -3px 0px rgba(0, 0, 0, 0.1);
            line-height: 0.9;
            margin-bottom: -15px;
            letter-spacing: -4px;
        }

        .logo-subtitle-large {
            font-size: 3.5rem;
            font-weight: 900;
            color: #1a4d2e;
            text-shadow: 5px 5px 0px rgba(255, 255, 255, 0.3);
            letter-spacing: 2px;
            margin-top: 8px;
        }

        /* Responsive untuk tablet */
        @media (max-width: 768px) {
            body {
                padding: 12px;
            }

            .login-container {
                padding: 28px 20px;
                border-radius: 18px;
            }

            .form-label {
                font-size: 0.9rem;
            }

            .form-input {
                padding: 12px 16px;
                font-size: 0.9rem;
                margin-bottom: 14px;
            }

            .submit-btn {
                padding: 13px;
                font-size: 0.95rem;
            }

            .checkbox-label {
                font-size: 0.8rem;
            }

            .link-text {
                font-size: 0.8rem;
            }

            .logo-text-large {
                font-size: 6rem;
                letter-spacing: -3px;
            }
            
            .logo-subtitle-large {
                font-size: 2.5rem;
                letter-spacing: 1.5px;
            }

            .logo-bg-large {
                padding: 30px 80px 25px 80px;
            }
        }

        /* Responsive untuk mobile */
        @media (max-width: 480px) {
            body {
                padding: 8px;
            }

            .login-container {
                padding: 24px 18px;
                border-radius: 16px;
                max-width: 100%;
            }

            .form-label {
                font-size: 0.85rem;
                margin-bottom: 6px;
            }

            .form-input {
                padding: 11px 14px;
                font-size: 0.85rem;
                margin-bottom: 12px;
            }

            .checkbox-container {
                margin-bottom: 16px;
            }

            .checkbox-container input[type="checkbox"] {
                width: 16px;
                height: 16px;
            }

            .checkbox-label {
                font-size: 0.75rem;
            }

            .submit-btn {
                padding: 12px;
                font-size: 0.9rem;
                letter-spacing: 0.5px;
            }

            .link-text {
                font-size: 0.75rem;
                margin-top: 14px;
            }

            .error-message {
                font-size: 0.75rem;
            }

            .status-message {
                font-size: 0.8rem;
                padding: 10px 14px;
            }

            .logo-text-large {
                font-size: 4rem;
                letter-spacing: -2px;
                text-shadow: 4px 4px 0px rgba(255, 255, 255, 0.4),
                             -2px -2px 0px rgba(0, 0, 0, 0.1);
            }
            
            .logo-subtitle-large {
                font-size: 1.8rem;
                letter-spacing: 1px;
                text-shadow: 3px 3px 0px rgba(255, 255, 255, 0.3);
            }

            .logo-bg-large {
                padding: 20px 50px 18px 50px;
                border-radius: 200px;
            }
        }

        /* Extra small devices */
        @media (max-width: 360px) {
            .login-container {
                padding: 20px 16px;
            }

            .logo-text-large {
                font-size: 3.5rem;
            }
            
            .logo-subtitle-large {
                font-size: 1.5rem;
            }

            .logo-bg-large {
                padding: 18px 40px 16px 40px;
            }
        }
    </style>

    <!-- Blur effects -->
    <div class="blur-bottom-right"></div>

    <!-- Wrapper untuk memastikan form di tengah -->
    <div style="display: flex; justify-content: center; align-items: center; min-height: 100vh; width: 100%;">
        <div class="login-container">
            <!-- Session Status -->
            @if (session('status'))
                <div class="status-message">
                    {{ session('status') }}
                </div>
            @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="form-label">Email</label>
                <input 
                    id="email" 
                    class="form-input" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    placeholder="yourmail@gmail.com"
                    required 
                    autofocus 
                    autocomplete="username"
                />
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="form-label">Password</label>
                <input 
                    id="password" 
                    class="form-input"
                    type="password"
                    name="password"
                    placeholder="••••••••"
                    required 
                    autocomplete="current-password"
                />
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me Checkbox -->
            <div class="checkbox-container">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    name="remember"
                />
                <label for="remember_me" class="checkbox-label">
                    I agree to the processing of Personal data
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                Log in
            </button>

            <!-- Register Link -->
            @if (Route::has('register'))
                <div class="link-text">
                    Belum punya akun?
                    <a href="{{ route('register') }}">
                        Daftar sekarang
                    </a>
                </div>
            @endif
        </form>
    </div>
    </div>
</x-guest-layout>