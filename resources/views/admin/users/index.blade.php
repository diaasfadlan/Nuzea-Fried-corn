<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User | Admin Nuzea</title>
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

        .animate-slideDown {
            animation: slideDown 0.6s ease-out forwards;
        }

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        /* Delay classes */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }

        /* Table row hover */
        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Avatar hover */
        .avatar-img {
            transition: transform 0.3s ease;
        }

        .avatar-img:hover {
            transform: scale(1.1);
        }

        /* Alert animations */
        @keyframes slideInFromTop {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-anim {
            animation: slideInFromTop 0.5s ease-out;
        }

        /* Empty state animation */
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .float-anim {
            animation: float 3s ease-in-out infinite;
        }

        /* Button hover */
        .btn-action {
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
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
                    <p class="text-yellow-300 text-sm">Kelola User</p>
                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="bg-white/20 hover:bg-white/30 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg hover:shadow-xl backdrop-blur-md">
               ← Kembali ke Dashboard
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-8 py-12 relative z-10">
        
        <!-- Header Section -->
        <div class="mb-10 animate-fadeInUp delay-100">
            <h2 class="text-4xl font-bold mb-3 flex items-center space-x-3">
                <span class="text-4xl">👥</span>
                <span class="bg-gradient-to-r from-[#446638] to-[#2d4a26] bg-clip-text text-transparent">Kelola User</span>
            </h2>
            <p class="text-gray-600 text-lg">Manajemen pengguna dan data akun</p>
            <div class="w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full mt-3"></div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert-anim bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-2xl mb-8 shadow-lg flex items-center space-x-3 animate-fadeInUp delay-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="alert-anim bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-4 rounded-2xl mb-8 shadow-lg flex items-center space-x-3 animate-fadeInUp delay-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Stats Card -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-green-500 mb-8 animate-fadeInUp delay-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold mb-1">Total Pengguna</p>
                    <p class="text-4xl font-bold text-green-600">{{ $users->count() }}</p>
                </div>
                <div class="bg-green-100 w-16 h-16 rounded-xl flex items-center justify-center">
                    <span class="text-4xl">👥</span>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        @if($users->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-20 animate-fadeInUp delay-400">
                <div class="bg-white rounded-3xl shadow-xl p-16 max-w-lg mx-auto">
                    <div class="float-anim mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-3">Belum Ada Pengguna</h3>
                    <p class="text-gray-500">Pengguna yang mendaftar akan muncul di sini.</p>
                </div>
            </div>
        @else
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden animate-fadeInUp delay-400">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-[#446638] to-[#2d4a26] text-white">
                            <tr>
                                <th class="p-4 text-left font-bold">Foto Profil</th>
                                <th class="p-4 text-left font-bold">Nama Lengkap</th>
                                <th class="p-4 text-left font-bold">Email</th>
                                <th class="p-4 text-left font-bold">Bergabung</th>
                                <th class="p-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($users as $index => $user)
                                <tr class="hover:bg-gray-50 transition-all duration-200 animate-fadeInUp" style="animation-delay: {{ 0.5 + ($index * 0.05) }}s; opacity: 0;">
                                    <td class="p-4">
                                        <div class="flex items-center">
                                            @if($user->profile_photo)
                                                <img src="{{ asset('storage/profile_photos/' . $user->profile_photo) }}" 
                                                     alt="{{ $user->name }}" 
                                                     class="avatar-img w-14 h-14 rounded-full object-cover shadow-lg border-2 border-gray-200">
                                            @else
                                                <div class="avatar-img w-14 h-14 bg-gradient-to-br from-[#446638] to-[#2d4a26] rounded-full flex items-center justify-center text-white font-bold text-xl shadow-lg">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div>
                                            <p class="font-bold text-lg text-gray-800">{{ $user->name }}</p>
                                            <p class="text-sm text-gray-500">ID: #{{ $user->id }}</p>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center space-x-2">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="text-gray-700">{{ $user->email }}</span>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="text-sm">
                                            <p class="font-semibold text-gray-700">{{ $user->created_at->format('d M Y') }}</p>
                                            <p class="text-gray-500">{{ $user->created_at->format('H:i') }} WIB</p>
                                            <p class="text-xs text-gray-400 mt-1">{{ $user->created_at->diffForHumans() }}</p>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center justify-center">
                                            <form action="{{ route('admin.users.delete', $user->id) }}" method="POST" onsubmit="return confirm('⚠️ Yakin ingin menghapus user {{ $user->name }}?\n\nSemua data termasuk transaksi akan hilang!')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn-action bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-5 py-2 rounded-xl font-bold shadow-md hover:shadow-lg transition-all duration-200 flex items-center space-x-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    <span>Hapus User</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Info Footer -->
            <div class="mt-6 bg-blue-50 border-2 border-blue-200 rounded-2xl p-6 animate-fadeInUp delay-500">
                <div class="flex items-start space-x-3">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="font-bold text-blue-900 mb-1">Informasi Penting</p>
                        <p class="text-sm text-blue-800">Menghapus user akan menghapus semua data terkait termasuk transaksi dan review. Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

</body>
</html>