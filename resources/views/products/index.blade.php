<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Background Pattern */
        body {
            background: linear-gradient(135deg, #f3f7f4 0%, #e8f3eb 100%);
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
                radial-gradient(circle at 20% 50%, rgba(68, 102, 56, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 215, 0, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        /* Animasi Navbar */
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

        /* Animasi Fade In Up */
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

        /* Animasi Scale In */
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

        /* Animasi untuk cards */
        @keyframes cardSlideIn {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Animasi Gradient Text */
        @keyframes text-gradient {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .animate-text-gradient {
            background: linear-gradient(90deg, #446638, #2d4a26, #5a7a4a, #446638);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: text-gradient 3s ease infinite;
        }

        /* Animasi expand untuk garis */
        @keyframes expand {
            from {
                width: 0;
                opacity: 0;
            }
            to {
                width: 6rem;
                opacity: 1;
            }
        }

        .animate-expand {
            animation: expand 0.8s ease-out 0.6s forwards;
            width: 0;
        }

        .animate-slideDown {
            animation: slideDown 0.6s ease-out forwards;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }

        .animate-cardSlideIn {
            animation: cardSlideIn 0.6s ease-out forwards;
            opacity: 0;
        }

        /* Delay classes */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-600 { animation-delay: 0.6s; }

        /* Card stagger delays */
        .card-1 { animation-delay: 0.1s; }
        .card-2 { animation-delay: 0.2s; }
        .card-3 { animation-delay: 0.3s; }
        .card-4 { animation-delay: 0.4s; }
        .card-5 { animation-delay: 0.5s; }
        .card-6 { animation-delay: 0.6s; }
        .card-7 { animation-delay: 0.7s; }
        .card-8 { animation-delay: 0.8s; }

        /* Hover effect untuk card */
        .product-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover {
            transform: translateY(-8px) scale(1.02);
        }

        .product-card:hover .product-image {
            transform: scale(1.1);
        }

        .product-image {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Button hover effect */
        .btn-detail {
            position: relative;
            overflow: hidden;
        }

        .btn-detail::before {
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

        .btn-detail:hover::before {
            width: 300px;
            height: 300px;
        }

        /* Decorative elements */
        .decoration-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(68, 102, 56, 0.1), rgba(255, 215, 0, 0.1));
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .decoration-1 {
            width: 200px;
            height: 200px;
            top: 10%;
            right: 5%;
            animation-delay: 0s;
        }

        .decoration-2 {
            width: 150px;
            height: 150px;
            bottom: 15%;
            left: 8%;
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
<body class="text-[#1f472b] font-sans overflow-x-hidden">

    <!-- Decorative Background Elements -->
    <div class="decoration-circle decoration-1"></div>
    <div class="decoration-circle decoration-2"></div>

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-[#446638] to-[#2d4a26] shadow-lg z-50 animate-slideDown">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-3 sm:py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-2 sm:space-x-3 animate-fadeInUp delay-100">
                    <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-8 sm:h-9 w-auto">
                    <span class="font-bold text-base sm:text-xl text-white whitespace-nowrap">Nuzea Fried Corn</span>
                </div>

                <!-- Hamburger Menu (Mobile) -->
                <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none z-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8 lg:space-x-12 font-medium text-white">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-200">Home</a>
                    <a href="{{ route('products.index') }}" class="text-yellow-300 font-semibold animate-fadeInUp delay-300">Product</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-400">Profile</a>
                    <a href="{{ route('contact') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-500">Contact</a>
                </div>

                
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="mobile-menu md:hidden">
                <div class="pt-4 pb-3 space-y-3">
                    <a href="{{ route('dashboard') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Home</a>
                    <a href="{{ route('products.index') }}" class="block text-yellow-300 font-semibold py-2">Product</a>
                    <a href="{{ route('profile.edit') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Profile</a>
                    <a href="{{ route('contact') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Contact</a>
                    
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <section class="pt-28 sm:pt-32 lg:pt-40 pb-12 sm:pb-16 lg:pb-20 max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        <!-- Header Section -->
        <div class="text-center mb-12 sm:mb-16 animate-fadeInUp delay-300">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-4 sm:mb-6 lg:mb-8 animate-text-gradient leading-relaxed pb-2 px-4">
                Katalog Produk Kami
            </h1>
            <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto animate-fadeInUp delay-400 leading-relaxed px-4">
                Temukan berbagai varian marning jagung pilihan dengan cita rasa yang menggugah selera
            </p>
            <div class="w-16 sm:w-24 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto mt-4 sm:mt-6 rounded-full animate-expand"></div>
        </div>

        @if($products->isEmpty())
            <div class="text-center py-12 sm:py-16 lg:py-20 animate-scaleIn delay-500 px-4">
                <div class="bg-white rounded-2xl shadow-lg p-8 sm:p-12 max-w-md mx-auto">
                    <svg class="w-16 h-16 sm:w-24 sm:h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-700 mb-2">Belum Ada Produk</h3>
                    <p class="text-sm sm:text-base text-gray-500">Produk akan segera hadir. Nantikan update dari kami!</p>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-6 lg:gap-8">
                @foreach($products as $index => $product)
                    <div class="product-card bg-white rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden animate-cardSlideIn card-{{ ($index % 8) + 1 }}">
                        <!-- Image Container -->
                        <div class="relative overflow-hidden h-48 sm:h-56 bg-gradient-to-br from-gray-100 to-gray-200">
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="product-image w-full h-full object-cover">
                            
                            <!-- Badge -->
                            <div class="absolute top-2 sm:top-3 right-2 sm:right-3 bg-yellow-400 text-[#1f472b] px-2 sm:px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                                New
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4 sm:p-5 space-y-2 sm:space-y-3">
                            <h2 class="text-lg sm:text-xl font-bold text-[#1f472b] line-clamp-1">{{ $product->name }}</h2>
                            <p class="text-gray-600 text-sm line-clamp-2 min-h-[40px]">
                                {{ Str::limit($product->description, 60) }}
                            </p>
                            
                            <div class="flex items-center justify-between pt-2">
                                <div>
                                    <p class="text-xs text-gray-500">Harga</p>
                                    <p class="text-xl sm:text-2xl font-bold text-[#446638]">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('products.show', $product->id) }}"
                               class="btn-detail block text-center mt-3 sm:mt-4 bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-[#1f472b] font-bold rounded-xl py-2.5 sm:py-3 text-sm sm:text-base shadow-md hover:shadow-lg transition-all duration-300 relative">
                                <span class="relative z-10">Lihat Detail</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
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