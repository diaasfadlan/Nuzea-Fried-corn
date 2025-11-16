<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f3f7f4] text-[#1f472b] font-sans">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-[#446638] shadow-md z-50">
        <div class="max-w-7xl mx-auto px-10 py-4 flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-9 w-auto">
                <span class="font-bold text-xl text-white">Nuzea Fried Corn</span>
            </div>

            <!-- Menu -->
            <div class="flex items-center space-x-12 font-medium text-white">
                <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition">Home</a>
                <a href="{{ route('products.index') }}" class="text-yellow-300 font-semibold">Product</a>
                <a href="{{ route('profile.edit') }}" class="hover:text-yellow-300 transition">Profile</a>
                <a href="#contact" class="hover:text-yellow-300 transition">Contact</a>
            </div>

            <!-- Tombol Keluar -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm transition">
                    Keluar
                </button>
            </form>
        </div>
    </nav>

    <!-- KONTEN -->
    <div class="pt-28 pb-16 max-w-6xl mx-auto px-6">
        <h1 class="text-3xl font-bold mb-8">👤 Profile Saya</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Profile Info -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow-md rounded-lg p-6 text-center">
                    <div class="w-24 h-24 bg-[#446638] rounded-full mx-auto mb-4 flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                    <h2 class="text-xl font-bold mb-2">{{ Auth::user()->name }}</h2>
                    <p class="text-gray-600 mb-4">{{ Auth::user()->email }}</p>
                    <a href="{{ route('profile.edit') }}" class="inline-block bg-yellow-400 text-[#1f472b] font-semibold px-4 py-2 rounded-lg hover:bg-yellow-500 transition">
                        Edit Profile
                    </a>
                </div>
            </div>

            <!-- Menu Options -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Update Password -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4">🔒 Update Password</h3>
                    <p class="text-gray-600 mb-4">Ubah password akun Anda untuk keamanan yang lebih baik.</p>
                    <a href="{{ route('profile.edit') }}" class="inline-block bg-blue-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                        Ubah Password
                    </a>
                </div>

                <!-- Transaction History -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4">💳 Riwayat Transaksi</h3>
                    <p class="text-gray-600 mb-4">Lihat semua transaksi yang telah Anda lakukan.</p>
                    <a href="{{ route('transactions.index') }}" class="inline-block bg-green-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-600 transition">
                        Lihat Riwayat
                    </a>
                </div>

                <!-- Logout -->
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-xl font-bold mb-4 text-red-600">🚪 Logout</h3>
                    <p class="text-gray-600 mb-4">Keluar dari akun Anda.</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-block bg-red-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-red-600 transition">
                            Logout
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
