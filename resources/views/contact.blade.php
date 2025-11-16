<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Background Pattern */
        body {
            background: linear-gradient(135deg, #1f472b 0%, #0d2818 100%);
            position: relative;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(157, 184, 61, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(244, 208, 63, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Animasi fade in dari bawah */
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

        /* Animasi fade in dari kiri */
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Animasi fade in dari kanan */
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Animasi slide down untuk navbar */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-100%);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi Scale */
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Animasi Float */
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        /* Class untuk animasi */
        .animate-slideDown {
            animation: slideDown 0.8s ease-out forwards;
        }

        .animate-fadeInLeft {
            animation: fadeInLeft 1s ease-out forwards;
        }

        .animate-fadeInRight {
            animation: fadeInRight 1s ease-out forwards;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        /* Delay untuk efek berurutan */
        .delay-100 { animation-delay: 0.1s; opacity: 0; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; }
        .delay-500 { animation-delay: 0.5s; opacity: 0; }
        .delay-600 { animation-delay: 0.6s; opacity: 0; }
        .delay-700 { animation-delay: 0.7s; opacity: 0; }
        .delay-800 { animation-delay: 0.8s; opacity: 0; }
        .delay-1000 { animation-delay: 1s; opacity: 0; }

        /* Social Media Card Hover */
        .social-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .social-card::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .social-card:hover::before {
            width: 300px;
            height: 300px;
        }

        .social-card:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        /* Icon animation */
        .social-icon {
            transition: all 0.3s ease;
        }

        .social-card:hover .social-icon {
            transform: scale(1.2) rotate(5deg);
        }

        /* Gradient text animation */
        @keyframes gradientText {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .gradient-text {
            background: linear-gradient(90deg, #9db83d, #f4d03f, #9db83d);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientText 3s ease infinite;
        }

        /* Decorative circles */
        .decoration-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(157, 184, 61, 0.2), rgba(244, 208, 63, 0.2));
            animation: float 6s ease-in-out infinite;
            z-index: 0;
        }

        .decoration-1 {
            width: 300px;
            height: 300px;
            top: 10%;
            right: 10%;
            animation-delay: 0s;
        }

        .decoration-2 {
            width: 200px;
            height: 200px;
            bottom: 15%;
            left: 5%;
            animation-delay: 2s;
        }

        /* Mobile menu toggle */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .mobile-menu.active {
            max-height: 500px;
        }

        /* Responsive decoration */
        @media (max-width: 768px) {
            .decoration-1, .decoration-2 {
                display: none;
            }
        }
    </style>
</head>
<body class="text-white font-sans overflow-x-hidden">

    <!-- Decorative Background -->
    <div class="decoration-circle decoration-1"></div>
    <div class="decoration-circle decoration-2"></div>

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-[#446638] to-[#2d4a26] shadow-lg z-50 animate-slideDown">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-2 animate-fadeInLeft delay-100">
                    <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-8 sm:h-10 w-auto">
                    <span class="font-bold text-sm sm:text-base lg:text-lg tracking-tight whitespace-nowrap">Nuzea Fried Corn</span>
                </div>

                <!-- Hamburger Menu (Mobile) -->
                <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none z-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-8 font-medium text-white text-sm lg:text-base">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-200">Home</a>
                    <a href="{{ route('products.index') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-300">Product</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-400">Profile</a>
                    <a href="{{ route('contact') }}" class="text-yellow-300 font-semibold animate-fadeInUp delay-500">Contact</a>
                </div>

                <!-- Tombol Keluar Desktop -->

            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="mobile-menu md:hidden">
                <div class="pt-4 pb-3 space-y-3">
                    <a href="{{ route('dashboard') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Home</a>
                    <a href="{{ route('products.index') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Product</a>
                    <a href="{{ route('profile.edit') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Profile</a>
                    <a href="{{ route('contact') }}" class="block text-yellow-300 font-semibold py-2">Contact</a>

                </div>
            </div>
        </div>
    </nav>

    <!-- CONTACT SECTION -->
    <section class="min-h-screen flex flex-col items-center justify-center px-4 sm:px-6 pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20 relative z-10">
        <div class="max-w-5xl mx-auto text-center w-full">
            <!-- Header -->
            <div class="mb-10 sm:mb-12 lg:mb-16 animate-fadeInUp delay-200">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 sm:mb-6 gradient-text px-4">
                    Hubungi Kami
                </h1>
                <p class="text-gray-200 text-base sm:text-lg lg:text-xl leading-relaxed max-w-2xl mx-auto px-4">
                    Terhubung dengan kami melalui media sosial dan dapatkan update terbaru tentang produk kami!
                </p>
                <div class="w-16 sm:w-20 lg:w-24 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto mt-4 sm:mt-6 rounded-full"></div>
            </div>

            <!-- Social Media Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8 mb-10 sm:mb-12 lg:mb-16">
                
                <!-- WhatsApp -->
                <a href="https://wa.me/6282138651813" target="_blank" class="social-card bg-gradient-to-br from-green-500 to-green-600 p-6 sm:p-8 lg:p-10 rounded-3xl shadow-2xl hover:shadow-3xl animate-scaleIn delay-400 relative">
                    <div class="relative z-10">
                        <div class="social-icon bg-white w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6 shadow-lg">
                            <svg class="w-10 h-10 sm:w-12 sm:h-12 text-green-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-bold mb-2 sm:mb-3">WhatsApp</h3>
                        <p class="text-white/90 mb-3 sm:mb-4 text-xs sm:text-sm">Chat langsung dengan kami</p>
                        <p class="text-white font-semibold text-base sm:text-lg break-all px-2">+62 821-3865-1813</p>
                        <div class="mt-4 sm:mt-6 inline-flex items-center space-x-2 bg-white/20 px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm">
                            <span>Klik untuk chat</span>
                            <span>→</span>
                        </div>
                    </div>
                </a>

                <!-- Instagram -->
                <a href="https://www.instagram.com/nuzea.official/" target="_blank" class="social-card bg-gradient-to-br from-pink-500 via-purple-500 to-indigo-500 p-6 sm:p-8 lg:p-10 rounded-3xl shadow-2xl hover:shadow-3xl animate-scaleIn delay-600 relative">
                    <div class="relative z-10">
                        <div class="social-icon bg-white w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6 shadow-lg">
                            <svg class="w-10 h-10 sm:w-12 sm:h-12 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-bold mb-2 sm:mb-3">Instagram</h3>
                        <p class="text-white/90 mb-3 sm:mb-4 text-xs sm:text-sm">Follow untuk update terbaru</p>
                        <p class="text-white font-semibold text-base sm:text-lg break-all px-2">@nuzea.official</p>
                        <div class="mt-4 sm:mt-6 inline-flex items-center space-x-2 bg-white/20 px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm">
                            <span>Lihat profil</span>
                            <span>→</span>
                        </div>
                    </div>
                </a>

                <!-- TikTok -->
                <a href="https://www.tiktok.com/@nuzea.official" target="_blank" class="social-card bg-gradient-to-br from-gray-800 via-gray-900 to-black p-6 sm:p-8 lg:p-10 rounded-3xl shadow-2xl hover:shadow-3xl animate-scaleIn delay-800 relative sm:col-span-2 md:col-span-1">
                    <div class="relative z-10">
                        <div class="social-icon bg-white w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center mx-auto mb-4 sm:mb-6 shadow-lg">
                            <svg class="w-10 h-10 sm:w-12 sm:h-12" viewBox="0 0 24 24" fill="none">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" fill="url(#tiktok-gradient)"/>
                                <defs>
                                    <linearGradient id="tiktok-gradient" x1="5" y1="2" x2="19.59" y2="20.1">
                                        <stop offset="0%" style="stop-color:#00f2ea"/>
                                        <stop offset="50%" style="stop-color:#ff0050"/>
                                        <stop offset="100%" style="stop-color:#00f2ea"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>
                        <h3 class="text-xl sm:text-2xl font-bold mb-2 sm:mb-3">TikTok</h3>
                        <p class="text-white/90 mb-3 sm:mb-4 text-xs sm:text-sm">Tonton video seru kami</p>
                        <p class="text-white font-semibold text-base sm:text-lg break-all px-2">@nuzea.official</p>
                        <div class="mt-4 sm:mt-6 inline-flex items-center space-x-2 bg-white/20 px-3 sm:px-4 py-2 rounded-full text-xs sm:text-sm">
                            <span>Kunjungi profil</span>
                            <span>→</span>
                        </div>
                    </div>
                </a>

            </div>

            <!-- Additional Info -->
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-6 sm:p-8 lg:p-10 animate-fadeInUp delay-1000">
                <h3 class="text-2xl sm:text-3xl font-bold mb-4 sm:mb-6">📍 Lokasi Kami</h3>
                <p class="text-gray-200 text-base sm:text-lg leading-relaxed mb-4 px-4">
                    Jl. Raya Jagung No. 123, Jakarta, Indonesia
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6 mt-6 sm:mt-8">
                    <div class="flex items-center justify-center space-x-3 bg-white/5 rounded-2xl p-4">
                        <span class="text-2xl sm:text-3xl flex-shrink-0">🕒</span>
                        <div class="text-left">
                            <p class="font-semibold text-white text-sm sm:text-base">Jam Operasional</p>
                            <p class="text-gray-300 text-xs sm:text-sm">Senin - Minggu: 08:00 - 20:00 WIB</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-center space-x-3 bg-white/5 rounded-2xl p-4">
                        <span class="text-2xl sm:text-3xl flex-shrink-0">✉️</span>
                        <div class="text-left min-w-0">
                            <p class="font-semibold text-white text-sm sm:text-base">Email</p>
                            <p class="text-gray-300 text-xs sm:text-sm break-all">info@nuzeafriedcorn.com</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('active');
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                    mobileMenu.classList.remove('active');
                }
            });
        }
    </script>

</body>
</html>