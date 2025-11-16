<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuzea Fried Corn</title>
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

        /* Background dengan gradient hijau dan kuning + Animasi */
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

        /* Efek blur kuning di kiri atas - ANIMASI */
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

        /* Efek blur kuning di kanan bawah - ANIMASI */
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

        /* Blur tengah tambahan - ANIMASI */
        .blur-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50%;
            height: 50%;
            background: radial-gradient(circle, rgba(244, 208, 63, 0.3) 0%, transparent 70%);
            filter: blur(100px);
            z-index: -1;
            animation: pulseCenter 15s ease-in-out infinite;
        }

        @keyframes pulseCenter {
            0%, 100% {
                transform: translate(-50%, -50%) scale(1);
                opacity: 0.3;
            }
            50% {
                transform: translate(-50%, -50%) scale(1.3);
                opacity: 0.5;
            }
        }

        /* Partikel dekoratif bergerak */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(244, 208, 63, 0.6);
            border-radius: 50%;
            z-index: 1;
            animation: float 20s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) translateX(50px);
                opacity: 0;
            }
        }

        .particle:nth-child(1) {
            left: 10%;
            animation-delay: 0s;
            animation-duration: 18s;
        }

        .particle:nth-child(2) {
            left: 30%;
            animation-delay: 2s;
            animation-duration: 22s;
        }

        .particle:nth-child(3) {
            left: 50%;
            animation-delay: 4s;
            animation-duration: 20s;
        }

        .particle:nth-child(4) {
            left: 70%;
            animation-delay: 6s;
            animation-duration: 19s;
        }

        .particle:nth-child(5) {
            left: 90%;
            animation-delay: 8s;
            animation-duration: 21s;
        }

        /* Container dengan entrance animation */
        .container {
            text-align: center;
            z-index: 10;
            animation: fadeInScale 1s ease-out;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Logo styling dengan ukuran lebih besar */
        .logo {
            position: relative;
            margin-bottom: 60px;
            display: block;
            animation: logoEntrance 1.2s ease-out;
        }

        @keyframes logoEntrance {
            0% {
                opacity: 0;
                transform: translateY(-50px) rotate(-5deg) scale(0.8);
            }
            60% {
                transform: translateY(10px) rotate(2deg) scale(1.05);
            }
            100% {
                opacity: 1;
                transform: translateY(0) rotate(0deg) scale(1);
            }
        }

        .logo-image {
            width: 500px;
            height: auto;
            display: block;
            margin: 0 auto;
            animation: logoFloat 6s ease-in-out infinite;
            filter: drop-shadow(0 15px 40px rgba(0, 0, 0, 0.4));
            transition: transform 0.3s ease;
        }

        .logo-image:hover {
            transform: scale(1.05) rotate(2deg);
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        /* Glow effect di belakang logo */
        .logo::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            height: 120%;
            background: radial-gradient(circle, rgba(244, 208, 63, 0.2) 0%, transparent 70%);
            filter: blur(40px);
            z-index: -1;
            animation: glowPulse 3s ease-in-out infinite;
        }

        @keyframes glowPulse {
            0%, 100% {
                opacity: 0.5;
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                opacity: 0.8;
                transform: translate(-50%, -50%) scale(1.1);
            }
        }

        /* Tagline/subtitle */
        .tagline {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            margin-bottom: 40px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            animation: fadeIn 1s ease-out 0.5s backwards;
            font-weight: 300;
            letter-spacing: 2px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Tombol Masuk dengan animasi lebih menarik */
        .btn-wrapper {
            animation: btnEntrance 1s ease-out 0.3s backwards;
        }

        @keyframes btnEntrance {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn {
            display: inline-block;
            padding: 18px 70px;
            background: linear-gradient(135deg, rgba(26, 77, 46, 0.8), rgba(13, 40, 24, 0.9));
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.4rem;
            font-weight: 700;
            border: 2px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
            letter-spacing: 1px;
        }

        /* Shimmer effect pada tombol */
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            background: linear-gradient(135deg, rgba(26, 77, 46, 1), rgba(13, 40, 24, 1));
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5), 0 0 30px rgba(157, 184, 61, 0.3);
            border-color: rgba(244, 208, 63, 0.6);
        }

        .btn:active {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .logo-image {
                width: 380px;
            }

            .btn {
                padding: 15px 55px;
                font-size: 1.2rem;
            }

            .tagline {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .logo-image {
                width: 300px;
            }

            .btn {
                padding: 12px 45px;
                font-size: 1.1rem;
            }

            .tagline {
                font-size: 0.9rem;
                margin-bottom: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Partikel dekoratif -->
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>

    <!-- Blur effect bottom right -->
    <div class="blur-bottom-right"></div>
    
    <!-- Blur effect center -->
    <div class="blur-center"></div>

    <div class="container">
        <!-- Logo Section -->
        <div class="logo">
            <img src="{{ asset('images/Group 11.png') }}" alt="Nuzea Fried Corn" class="logo-image">
        </div>

        <!-- Tagline -->
        <p class="tagline">Kelezatan Jagung dalam Setiap Gigitan</p>

        <!-- Button Masuk -->
        <div class="btn-wrapper">
            <a href="{{ route('login') }}" class="btn">Masuk</a>
        </div>
    </div>
</body>
</html>