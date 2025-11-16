<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil | Nuzea Fried Corn</title>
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

        /* Animasi Fade In */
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
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Animasi Slide */
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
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

        .animate-slideInLeft {
            animation: slideInLeft 0.8s ease-out forwards;
            opacity: 0;
        }

        .animate-slideInRight {
            animation: slideInRight 0.8s ease-out forwards;
            opacity: 0;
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

        /* Avatar pulse effect */
        @keyframes avatarPulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(68, 102, 56, 0.7);
            }
            50% {
                box-shadow: 0 0 0 15px rgba(68, 102, 56, 0);
            }
        }

        .avatar-pulse {
            animation: avatarPulse 2s infinite;
        }

        /* Card hover effects */
        .profile-card {
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .form-card {
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        /* Input focus effect */
        input:focus, textarea:focus {
            transform: translateY(-2px);
            transition: all 0.2s ease;
        }

        /* Success message animation */
        @keyframes slideInFromRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .success-message {
            animation: slideInFromRight 0.5s ease-out;
        }

        /* File input custom styling */
        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
        }

        .file-input-wrapper input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-input-wrapper .btn-file {
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #446638, #2d4a26);
            color: white;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .file-input-wrapper:hover .btn-file {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(68, 102, 56, 0.3);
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
    </style>
</head>
<body class="text-[#1f472b] font-sans overflow-x-hidden">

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
                <button id="mobile-menu-btn" class="md:hidden text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8 lg:space-x-12 font-medium text-white">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-200">Home</a>
                    <a href="{{ route('products.index') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-300">Product</a>
                    <a href="{{ route('profile.edit') }}" class="text-yellow-300 font-semibold animate-fadeInUp delay-400">Profile</a>
                    <a href="{{ route('contact') }}" class="hover:text-yellow-300 transition duration-200 animate-fadeInUp delay-500">Contact</a>
                </div>

                <!-- Tombol Keluar Desktop -->
                <form method="POST" action="{{ route('logout') }}" class="hidden md:block animate-fadeInUp delay-600">
                    @csrf
                    <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm transition duration-200 shadow-md hover:shadow-lg">
                        Keluar
                    </button>
                </form>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="mobile-menu md:hidden">
                <div class="pt-4 pb-3 space-y-3">
                    <a href="{{ route('dashboard') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Home</a>
                    <a href="{{ route('products.index') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Product</a>
                    <a href="{{ route('profile.edit') }}" class="block text-yellow-300 font-semibold py-2">Profile</a>
                    <a href="{{ route('contact') }}" class="block text-white hover:text-yellow-300 transition duration-200 py-2">Contact</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm transition duration-200 shadow-md">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- PROFILE SECTION -->
    <section class="pt-24 sm:pt-28 lg:pt-32 pb-12 sm:pb-16 lg:pb-20 max-w-6xl mx-auto px-4 sm:px-6 relative z-10">
        <!-- Header -->
        <div class="mb-8 sm:mb-10 animate-fadeInUp delay-300">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2 sm:mb-3 flex items-center space-x-2 sm:space-x-3">
                <span class="text-2xl sm:text-3xl lg:text-4xl">👤</span>
                <span class="bg-gradient-to-r from-[#446638] to-[#2d4a26] bg-clip-text text-transparent">Edit Profil</span>
            </h1>
            <p class="text-gray-600 text-sm sm:text-base lg:text-lg">Kelola informasi pribadi dan keamanan akun Anda</p>
            <div class="w-16 sm:w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full mt-2 sm:mt-3"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8">

            <!-- Profile Info Card -->
            <div class="lg:col-span-1 animate-slideInLeft delay-400">
                <div class="profile-card bg-white shadow-xl rounded-2xl p-6 sm:p-8 text-center border-2 border-transparent hover:border-yellow-400">
                    <!-- Avatar -->
                    <div class="relative inline-block mb-4 sm:mb-6">
                        <div class="w-24 h-24 sm:w-32 sm:h-32 bg-gradient-to-br from-[#446638] to-[#2d4a26] rounded-full mx-auto flex items-center justify-center overflow-hidden avatar-pulse shadow-2xl">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/profile_photos/' . $user->profile_photo) }}" alt="Profile Photo" class="w-full h-full object-cover">
                            @else
                                <span class="text-white text-3xl sm:text-4xl font-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            @endif
                        </div>
                        <!-- Camera icon overlay -->
                        <div class="absolute bottom-1 right-1 sm:bottom-2 sm:right-2 bg-yellow-400 rounded-full p-1.5 sm:p-2 shadow-lg">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5 text-[#1f472b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <h2 class="text-xl sm:text-2xl font-bold mb-2 text-[#1f472b] break-words">{{ $user->name }}</h2>
                    <p class="text-gray-600 text-sm sm:text-base mb-3 break-all">{{ $user->email }}</p>
                    
                    <!-- Member badge -->
                    <div class="inline-flex items-center space-x-2 bg-gradient-to-r from-yellow-100 to-yellow-200 px-3 sm:px-4 py-1.5 sm:py-2 rounded-full mb-3 sm:mb-4">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 text-yellow-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                        </svg>
                        <span class="text-xs sm:text-sm font-semibold text-yellow-800">Member sejak {{ $user->created_at ? $user->created_at->format('M Y') : 'N/A' }}</span>
                    </div>

                    <!-- Quick stats -->
                    <div class="grid grid-cols-2 gap-3 sm:gap-4 mt-4 sm:mt-6 pt-4 sm:pt-6 border-t border-gray-200">
                        <div>
                            <p class="text-xl sm:text-2xl font-bold text-[#446638]">{{ $transactions->count() }}</p>
                            <p class="text-xs text-gray-500">Transaksi</p>
                        </div>
                        <div>
                            <p class="text-xl sm:text-2xl font-bold text-[#446638]">{{ $user->reviews ? $user->reviews->count() : 0 }}</p>
                            <p class="text-xs text-gray-500">Review</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Forms Section -->
            <div class="lg:col-span-2 space-y-5 sm:space-y-6">

                <!-- Update Profile Information -->
                <div class="form-card bg-white shadow-xl rounded-2xl p-5 sm:p-8 animate-slideInRight delay-500 border border-gray-100">
                    <div class="flex items-center space-x-2 sm:space-x-3 mb-4 sm:mb-6">
                        <div class="bg-gradient-to-br from-blue-100 to-blue-200 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">📝</span>
                        </div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#1f472b]">Informasi Profil</h3>
                    </div>
                    
                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4 sm:space-y-5">
                        @csrf
                        @method('patch')

                        <div>
                            <label for="profile_photo" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Foto Profil</label>
                            <div class="file-input-wrapper">
                                <span class="btn-file text-sm">Pilih Foto</span>
                                <input id="profile_photo" name="profile_photo" type="file" accept="image/*">
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Format: JPEG, PNG, JPG, GIF. Maksimal 2MB.</p>
                            @error('profile_photo')
                                <p class="mt-2 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Nama</label>
                            <input id="name" name="name" type="text" 
                                   class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <p class="mt-2 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input id="email" name="email" type="email" 
                                   class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all" 
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <p class="mt-2 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" 
                                class="w-full sm:w-auto bg-gradient-to-r from-[#446638] to-[#2d4a26] text-white font-bold px-6 sm:px-8 py-2.5 sm:py-3 text-sm sm:text-base rounded-xl hover:from-[#2d4a26] hover:to-[#1a3319] transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Simpan Perubahan
                        </button>

                        @if (session('status') === 'profile-updated')
                            <p class="success-message text-xs sm:text-sm text-green-600 bg-green-50 px-3 sm:px-4 py-2 rounded-lg inline-block">✓ Profil berhasil diperbarui!</p>
                        @endif
                    </form>
                </div>

                <!-- Update Password -->
                <div class="form-card bg-white shadow-xl rounded-2xl p-5 sm:p-8 animate-slideInRight delay-600 border border-gray-100">
                    <div class="flex items-center space-x-2 sm:space-x-3 mb-4 sm:mb-6">
                        <div class="bg-gradient-to-br from-purple-100 to-purple-200 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">🔒</span>
                        </div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#1f472b]">Update Password</h3>
                    </div>
                    
                    <form method="post" action="{{ route('password.update') }}" class="space-y-4 sm:space-y-5">
                        @csrf
                        @method('put')

                        <div>
                            <label for="current_password" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Password Lama</label>
                            <input id="current_password" name="current_password" type="password" 
                                   class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all" 
                                   required>
                            @error('current_password')
                                <p class="mt-2 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                            <input id="password" name="password" type="password" 
                                   class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all" 
                                   required>
                            @error('password')
                                <p class="mt-2 text-xs sm:text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs sm:text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" 
                                   class="w-full px-3 sm:px-4 py-2.5 sm:py-3 text-sm sm:text-base border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all" 
                                   required>
                        </div>

                        <button type="submit" 
                                class="w-full sm:w-auto bg-gradient-to-r from-purple-500 to-purple-600 text-white font-bold px-6 sm:px-8 py-2.5 sm:py-3 text-sm sm:text-base rounded-xl hover:from-purple-600 hover:to-purple-700 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Update Password
                        </button>

                        @if (session('status') === 'password-updated')
                            <p class="success-message text-xs sm:text-sm text-green-600 bg-green-50 px-3 sm:px-4 py-2 rounded-lg inline-block">✓ Password berhasil diperbarui!</p>
                        @endif
                    </form>
                </div>

                <!-- Transaction History -->
                <div class="form-card bg-white shadow-xl rounded-2xl p-5 sm:p-8 animate-slideInRight delay-700 border border-gray-100">
                    <div class="flex items-center space-x-2 sm:space-x-3 mb-4 sm:mb-6">
                        <div class="bg-gradient-to-br from-green-100 to-green-200 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">💳</span>
                        </div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-[#1f472b]">Riwayat Transaksi</h3>
                    </div>
                    
                    @if($transactions->isEmpty())
                        <div class="text-center py-8 sm:py-12">
                            <div class="text-4xl sm:text-5xl lg:text-6xl mb-3 sm:mb-4">📦</div>
                            <p class="text-gray-600 text-base sm:text-lg">Belum ada transaksi.</p>
                            <p class="text-gray-500 text-xs sm:text-sm mt-2">Yuk mulai belanja produk kami!</p>
                        </div>
                    @else
                        <div class="space-y-3 sm:space-y-4 max-h-80 sm:max-h-96 overflow-y-auto">
                            @foreach($transactions as $trx)
                                <div class="border-2 border-gray-100 rounded-xl p-4 sm:p-5 hover:border-yellow-400 transition-all hover:shadow-md">
                                    <div class="flex flex-col sm:flex-row justify-between sm:items-start gap-3">
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <h4 class="font-bold text-base sm:text-lg text-[#1f472b] break-words">{{ $trx->nama }}</h4>
                                                <span class="px-2 py-1 text-xs rounded-full whitespace-nowrap {{ $trx->status === 'paid' ? 'bg-green-100 text-green-800' : ($trx->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ ucfirst($trx->status) }}
                                                </span>
                                            </div>
                                            <p class="text-gray-600 text-xs sm:text-sm mb-1 break-words">📍 {{ $trx->alamat }}</p>
                                            <p class="text-xs sm:text-sm text-gray-500 break-words">💰 {{ $trx->metode_pembayaran }}</p>
                                            <p class="text-xs text-gray-400 mt-2">🕒 {{ $trx->created_at ? $trx->created_at->format('d M Y, H:i') : 'N/A' }}</p>
                                        </div>
                                        <div class="text-left sm:text-right sm:ml-4 flex-shrink-0">
                                            <p class="font-bold text-lg sm:text-xl text-[#446638]">Rp {{ number_format($trx->total, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Delete Account -->
                <div class="form-card bg-gradient-to-br from-red-50 to-red-100 shadow-xl rounded-2xl p-5 sm:p-8 animate-slideInRight delay-800 border-2 border-red-200">
                    <div class="flex items-center space-x-2 sm:space-x-3 mb-4 sm:mb-6">
                        <div class="bg-gradient-to-br from-red-200 to-red-300 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center flex-shrink-0">
                            <span class="text-xl sm:text-2xl">⚠️</span>
                        </div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-red-700">Zona Berbahaya</h3>
                    </div>
                    
                    <p class="text-gray-700 text-sm sm:text-base mb-4 sm:mb-6 leading-relaxed">Setelah akun dihapus, semua data Anda akan hilang secara permanen dan tidak dapat dipulihkan. Harap pertimbangkan dengan matang sebelum melanjutkan.</p>
                    
                    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('⚠️ PERINGATAN!\n\nApakah Anda benar-benar yakin ingin menghapus akun?\n\nSemua data termasuk:\n- Informasi profil\n- Riwayat transaksi\n- Review produk\n\nAkan hilang PERMANEN dan tidak dapat dikembalikan!')">
                        @csrf
                        @method('delete')
                        <button type="submit" 
                                class="w-full sm:w-auto bg-gradient-to-r from-red-600 to-red-700 text-white font-bold px-6 sm:px-8 py-2.5 sm:py-3 text-sm sm:text-base rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Hapus Akun Permanen
                        </button>
                    </form>
                </div>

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