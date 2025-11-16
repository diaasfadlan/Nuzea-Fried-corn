<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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

        /* Animasi zoom in untuk gambar */
        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Animasi pulse untuk background blur */
        @keyframes pulse {
            0%, 100% {
                opacity: 0.4;
                transform: scale(1.25);
            }
            50% {
                opacity: 0.6;
                transform: scale(1.35);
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

        .animate-zoomIn {
            animation: zoomIn 1.2s ease-out forwards;
        }

        .animate-pulse-custom {
            animation: pulse 3s ease-in-out infinite;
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

        /* Mobile menu toggle */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .mobile-menu.active {
            max-height: 500px;
        }
    </style>
</head>
<body class="bg-[#1f472b] text-white font-sans overflow-x-hidden">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-[#446638] shadow-lg z-50 animate-slideDown">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-2 animate-fadeInLeft delay-100">
                    <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-8 sm:h-10 w-auto">
                    <span class="font-bold text-sm sm:text-lg tracking-tight whitespace-nowrap">Nuzea Fried Corn</span>
                </div>

                <!-- Hamburger Menu (Mobile) -->
                <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8 font-medium text-white">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-200">Home</a>
                    <a href="{{ route('products.index') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-300">Product</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-400">Profile</a>
                    <a href="{{ route('contact') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-500">Contact</a>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="mobile-menu md:hidden">
                <div class="pt-4 pb-3 space-y-3">
                    <a href="{{ route('dashboard') }}" class="block hover:text-yellow-300 transition duration-200 py-2">Home</a>
                    <a href="{{ route('products.index') }}" class="block hover:text-yellow-300 transition duration-200 py-2">Product</a>
                    <a href="{{ route('profile.edit') }}" class="block hover:text-yellow-300 transition duration-200 py-2">Profile</a>
                    <a href="{{ route('contact') }}" class="block hover:text-yellow-300 transition duration-200 py-2">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="min-h-screen flex flex-col md:flex-row items-center justify-between max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-24 md:pt-32">
        <!-- Kiri -->
        <div class="w-full md:w-1/2 space-y-4 sm:space-y-6 md:pr-8 lg:pr-16">
            <!-- Logo Nuzea Besar -->
            <img src="{{ asset('images/Group 11.png') }}" 
                 alt="Nuzea Text" 
                 class="h-20 sm:h-28 md:h-32 lg:h-40 mb-2 sm:mb-4 animate-fadeInLeft delay-400">
            
            <p class="text-gray-100 leading-relaxed text-justify text-sm sm:text-base lg:text-lg animate-fadeInLeft delay-600">
                Marning jagung adalah camilan tradisional khas Indonesia yang terbuat dari biji jagung pilihan,
                diolah dengan cara digoreng hingga renyah, lalu dibumbui dengan cita rasa gurih dan lezat.
                Teksturnya yang garing berpadu dengan rasa jagung asli menjadikannya teman sempurna saat bersantai,
                belajar, bekerja, atau berkumpul bersama keluarga.
            </p>
            
            <a href="{{ route('products.index') }}"
               class="inline-block bg-yellow-400 text-[#1f472b] px-6 sm:px-8 py-2.5 sm:py-3 rounded-lg font-bold text-base sm:text-lg hover:bg-yellow-500 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1 animate-fadeInLeft delay-800">
                Lihat Produk
            </a>
        </div>

        <!-- Kanan -->
        <div class="w-full md:w-1/2 flex justify-center md:justify-end mt-8 sm:mt-10 md:mt-0 relative">
            <div class="relative w-full max-w-[300px] sm:max-w-[400px] md:max-w-[500px] lg:max-w-[600px]">
                <!-- Efek blur background dengan animasi pulse -->
                <div class="absolute inset-0 rounded-full bg-[#2b5a38]/40 blur-3xl scale-125 animate-pulse-custom"></div>
                
                <!-- Gambar produk -->
                <img src="{{ asset('images/Group 7.png') }}" 
                     alt="Produk Nuzea"
                     class="relative w-full drop-shadow-2xl transform hover:scale-105 transition duration-500 animate-zoomIn delay-500">
            </div>
        </div>
    </section>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
        });
    </script>

</body>
</html>