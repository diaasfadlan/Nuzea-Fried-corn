<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi | Admin Nuzea</title>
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

        .animate-slideInRight {
            animation: slideInRight 0.5s ease-out forwards;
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

        /* Success message animation */
        @keyframes successSlide {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-alert {
            animation: successSlide 0.5s ease-out;
        }

        /* Button hover effects */
        .btn-verify {
            transition: all 0.3s ease;
        }

        .btn-verify:hover {
            transform: scale(1.05);
        }

        /* Badge pulse */
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.7;
            }
        }

        .badge-pending {
            animation: pulse 2s ease-in-out infinite;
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
                    <p class="text-yellow-300 text-sm">Kelola Transaksi</p>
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
                <span class="text-4xl">🧾</span>
                <span class="bg-gradient-to-r from-[#446638] to-[#2d4a26] bg-clip-text text-transparent">Daftar Transaksi</span>
            </h2>
            <p class="text-gray-600 text-lg">Kelola dan verifikasi pembayaran pelanggan</p>
            <div class="w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full mt-3"></div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="success-alert bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-2xl mb-8 shadow-lg flex items-center space-x-3 animate-fadeInUp delay-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Transactions Table -->
        @if($transactions->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-20 animate-fadeInUp delay-300">
                <div class="bg-white rounded-3xl shadow-xl p-16 max-w-lg mx-auto">
                    <div class="float-anim mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-3">Belum Ada Transaksi</h3>
                    <p class="text-gray-500">Transaksi pelanggan akan muncul di sini.</p>
                </div>
            </div>
        @else
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-blue-500 animate-fadeInUp delay-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-semibold mb-1">Total Transaksi</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $transactions->count() }}</p>
                        </div>
                        <div class="bg-blue-100 w-14 h-14 rounded-xl flex items-center justify-center">
                            <span class="text-3xl">📊</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-yellow-500 animate-fadeInUp delay-400">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-semibold mb-1">Pending</p>
                            <p class="text-3xl font-bold text-yellow-600">{{ $transactions->where('status', 'pending')->count() }}</p>
                        </div>
                        <div class="bg-yellow-100 w-14 h-14 rounded-xl flex items-center justify-center">
                            <span class="text-3xl">⏳</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-green-500 animate-fadeInUp delay-500">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm font-semibold mb-1">Verified</p>
                            <p class="text-3xl font-bold text-green-600">{{ $transactions->where('status', 'paid')->count() }}</p>
                        </div>
                        <div class="bg-green-100 w-14 h-14 rounded-xl flex items-center justify-center">
                            <span class="text-3xl">✅</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden animate-fadeInUp delay-600">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-[#446638] to-[#2d4a26] text-white">
                            <tr>
                                <th class="p-4 text-left font-bold">ID</th>
                                <th class="p-4 text-left font-bold">Nama Pelanggan</th>
                                <th class="p-4 text-left font-bold">Alamat</th>
                                <th class="p-4 text-left font-bold">Total</th>
                                <th class="p-4 text-left font-bold">Metode</th>
                                <th class="p-4 text-center font-bold">Status</th>
                                <th class="p-4 text-left font-bold">Tanggal</th>
                                <th class="p-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($transactions as $index => $t)
                                <tr class="hover:bg-gray-50 transition-all duration-200 animate-fadeInUp" style="animation-delay: {{ 0.7 + ($index * 0.05) }}s; opacity: 0;">
                                    <td class="p-4">
                                        <div class="flex items-center space-x-2">
                                            <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold text-sm">
                                                {{ $t->id }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-gradient-to-br from-[#446638] to-[#2d4a26] rounded-full flex items-center justify-center text-white font-bold">
                                                {{ substr($t->nama, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-800">{{ $t->nama }}</p>
                                                <p class="text-sm text-gray-500">{{ $t->user->email ?? 'N/A' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <p class="text-gray-700 max-w-xs truncate" title="{{ $t->alamat }}">
                                            📍 {{ $t->alamat }}
                                        </p>
                                    </td>
                                    <td class="p-4">
                                        <p class="font-bold text-xl text-[#446638]">Rp {{ number_format($t->total, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="p-4">
                                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            💳 {{ ucfirst($t->metode_pembayaran) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center">
                                        @if($t->status == 'paid')
                                            <span class="inline-flex items-center space-x-1 bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-bold shadow-md">
                                                <span>✅</span>
                                                <span>Verified</span>
                                            </span>
                                        @else
                                            <span class="badge-pending inline-flex items-center space-x-1 bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm font-bold shadow-md">
                                                <span>⏳</span>
                                                <span>Pending</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <div class="text-sm">
                                            <p class="font-semibold text-gray-700">{{ $t->created_at->format('d M Y') }}</p>
                                            <p class="text-gray-500">{{ $t->created_at->format('H:i') }} WIB</p>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center justify-center space-x-2">
                                            @if($t->status == 'pending')
                                                <form action="{{ route('admin.transactions.verify', $t->id) }}" method="POST" onsubmit="return confirm('Yakin ingin verifikasi transaksi ini?')">
                                                    @csrf
                                                    <button class="btn-verify bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center space-x-2">
                                                        <span>✅</span>
                                                        <span>Verifikasi</span>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-green-600 font-semibold text-sm">Terverifikasi</span>
                                            @endif
                                            
                                            @if($t->payment_proof)
                                                <a href="{{ asset('storage/' . $t->payment_proof) }}" target="_blank"
                                                   class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-4 py-2 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center space-x-2">
                                                    <span>📄</span>
                                                    <span>Struk</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination Info (if needed) -->
            <div class="mt-6 text-center text-gray-600 animate-fadeInUp delay-800">
                <p>Menampilkan {{ $transactions->count() }} transaksi</p>
            </div>
        @endif
    </div>

</body>
</html>