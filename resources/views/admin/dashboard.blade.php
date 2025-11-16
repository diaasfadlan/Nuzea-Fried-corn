<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Nuzea Fried Corn</title>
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

        /* Animasi */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .animate-slideDown {
            animation: slideDown 0.6s ease-out forwards;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
            opacity: 0;
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        /* Delay classes */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-600 { animation-delay: 0.6s; }
        .delay-700 { animation-delay: 0.7s; }
        .delay-800 { animation-delay: 0.8s; }

        /* Card hover effects */
        .menu-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .menu-card:hover::before {
            left: 100%;
        }

        .menu-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        /* Icon animation */
        .menu-icon {
            transition: all 0.4s ease;
        }

        .menu-card:hover .menu-icon {
            transform: scale(1.2) rotate(10deg);
        }

        /* Stats counter animation */
        @keyframes countUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .stat-number {
            animation: countUp 0.8s ease-out forwards;
        }

        /* Welcome card gradient animation */
        @keyframes gradientShift {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .gradient-animated {
            background-size: 200% 200%;
            animation: gradientShift 3s ease infinite;
        }

        /* Pulse effect */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        .pulse-slow {
            animation: pulse 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="text-[#1f472b] font-sans min-h-screen">

    <!-- Header/Navbar -->
    <header class="bg-gradient-to-r from-[#446638] to-[#2d4a26] shadow-lg animate-slideDown">
        <div class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-12 w-auto">
                <div>
                    <h1 class="text-2xl font-bold text-white">Admin Panel</h1>
                    <p class="text-yellow-300 text-sm">Nuzea Fried Corn</p>
                </div>
            </div>

            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
               Keluar
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-8 py-12 relative z-10">
        
        <!-- Welcome Section -->
        <div class="mb-12 animate-fadeInUp delay-100">
            <div class="gradient-animated bg-gradient-to-r from-[#446638] via-[#5a7a4a] to-[#446638] rounded-3xl p-10 shadow-2xl text-white relative overflow-hidden">
                <!-- Decorative circles -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center animate-float">
                            <span class="text-3xl">👋</span>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold">Selamat Datang Kembali!</h2>
                            <p class="text-yellow-200 text-lg">{{ $admin->name }}</p>
                        </div>
                    </div>
                    <p class="text-white/90 text-lg mt-4 max-w-2xl">
                        Kelola bisnis Anda dengan mudah melalui dashboard admin yang modern dan intuitif.
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-indigo-500 animate-scaleIn delay-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Total Produk</p>
                        <p class="stat-number text-3xl font-bold text-indigo-600">{{ $totalProducts ?? 0 }}</p>
                    </div>
                    <div class="bg-indigo-100 w-14 h-14 rounded-xl flex items-center justify-center">
                        <span class="text-3xl">📦</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-green-500 animate-scaleIn delay-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Total User</p>
                        <p class="stat-number text-3xl font-bold text-green-600">{{ $totalUsers ?? 0 }}</p>
                    </div>
                    <div class="bg-green-100 w-14 h-14 rounded-xl flex items-center justify-center">
                        <span class="text-3xl">👥</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-yellow-500 animate-scaleIn delay-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Pesanan Baru</p>
                        <p class="stat-number text-3xl font-bold text-yellow-600">{{ $pendingOrders ?? 0 }}</p>
                    </div>
                    <div class="bg-yellow-100 w-14 h-14 rounded-xl flex items-center justify-center pulse-slow">
                        <span class="text-3xl">🛒</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-red-500 animate-scaleIn delay-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Total Penjualan</p>
                        <p class="stat-number text-3xl font-bold text-red-600">{{ $totalTransactions ?? 0 }}</p>
                    </div>
                    <div class="bg-red-100 w-14 h-14 rounded-xl flex items-center justify-center">
                        <span class="text-3xl">📊</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Cards -->
        <div class="mb-8 animate-fadeInUp delay-600">
            <h3 class="text-2xl font-bold mb-6 text-[#1f472b]">Menu Utama</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- Kelola Produk -->
                <a href="{{ route('admin.products') }}" class="menu-card bg-gradient-to-br from-indigo-500 to-indigo-700 text-white rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="menu-icon bg-white/20 backdrop-blur-md w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                            <span class="text-5xl">📦</span>
                        </div>
                        <h4 class="text-3xl font-bold mb-3">Kelola Produk</h4>
                        <p class="text-indigo-100 text-lg mb-6">Tambah, edit, atau hapus produk yang tersedia</p>
                        <div class="flex items-center space-x-2 text-lg font-semibold">
                            <span>Kelola Sekarang</span>
                            <span class="transform group-hover:translate-x-2 transition-transform">→</span>
                        </div>
                    </div>
                </a>

                <!-- Kelola User -->
                <a href="{{ route('admin.users') }}" class="menu-card bg-gradient-to-br from-green-500 to-green-700 text-white rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="menu-icon bg-white/20 backdrop-blur-md w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                            <span class="text-5xl">👥</span>
                        </div>
                        <h4 class="text-3xl font-bold mb-3">Kelola User</h4>
                        <p class="text-green-100 text-lg mb-6">Manajemen pengguna dan hak akses sistem</p>
                        <div class="flex items-center space-x-2 text-lg font-semibold">
                            <span>Kelola Sekarang</span>
                            <span class="transform group-hover:translate-x-2 transition-transform">→</span>
                        </div>
                    </div>
                </a>

                <!-- Kelola Pesanan -->
                <a href="{{ route('admin.transactions') }}" class="menu-card bg-gradient-to-br from-yellow-500 to-yellow-700 text-white rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="menu-icon bg-white/20 backdrop-blur-md w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                            <span class="text-5xl">🛒</span>
                        </div>
                        <h4 class="text-3xl font-bold mb-3">Kelola Pesanan</h4>
                        <p class="text-yellow-100 text-lg mb-6">Monitor dan proses pesanan pelanggan</p>
                        <div class="flex items-center space-x-2 text-lg font-semibold">
                            <span>Kelola Sekarang</span>
                            <span class="transform group-hover:translate-x-2 transition-transform">→</span>
                        </div>
                    </div>
                </a>

                <!-- Laporan Penjualan -->
                <a href="{{ route('admin.reports') }}" class="menu-card bg-gradient-to-br from-red-500 to-red-700 text-white rounded-3xl p-8 shadow-2xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <div class="menu-icon bg-white/20 backdrop-blur-md w-20 h-20 rounded-2xl flex items-center justify-center mb-6">
                            <span class="text-5xl">📊</span>
                        </div>
                        <h4 class="text-3xl font-bold mb-3">Laporan Penjualan</h4>
                        <p class="text-red-100 text-lg mb-6">Analisis penjualan dan performa bisnis</p>
                        <div class="flex items-center space-x-2 text-lg font-semibold">
                            <span>Lihat Laporan</span>
                            <span class="transform group-hover:translate-x-2 transition-transform">→</span>
                        </div>
                    </div>
                </a>

            </div>
        </div>

        <!-- Footer Info -->
        <div class="bg-white/50 backdrop-blur-md rounded-2xl p-6 text-center animate-fadeInUp delay-800 border border-gray-200">
            <p class="text-gray-600">
                <span class="font-semibold">💡 Tips:</span> Gunakan menu di atas untuk mengelola berbagai aspek bisnis Anda dengan mudah dan efisien.
            </p>
        </div>

    </div>

</body>
</html>