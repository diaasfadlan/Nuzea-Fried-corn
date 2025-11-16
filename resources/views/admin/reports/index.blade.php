<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Background Pattern */
        body {
            background: linear-gradient(135deg, #f3f7f4 0%, #e8f3eb 100%);
            position: relative;
            min-height: 100vh;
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

        /* Animations */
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

        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
            opacity: 0;
        }

        /* Delay classes */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }

        /* Card hover effects */
        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Table responsive */
        .table-container {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-container::-webkit-scrollbar {
            height: 8px;
        }

        .table-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-thumb {
            background: #446638;
            border-radius: 10px;
        }

        .table-container::-webkit-scrollbar-thumb:hover {
            background: #2d4a26;
        }

        /* Input date styling */
        input[type="date"] {
            position: relative;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(25%) sepia(14%) saturate(1647%) hue-rotate(80deg);
        }
    </style>
</head>
<body class="text-[#1f472b] font-sans">

    <!-- KONTEN -->
    <div class="pt-8 sm:pt-12 pb-12 sm:pb-20 max-w-7xl mx-auto px-4 sm:px-6 relative z-10">
        
        <!-- Back Button & Header -->
        <div class="mb-6 sm:mb-8 animate-fadeInUp delay-100">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center space-x-2 text-[#446638] hover:text-[#2d4a26] font-semibold mb-4 sm:mb-6 transition-colors group">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span class="text-sm sm:text-base">Kembali</span>
            </a>
            
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold mb-2 sm:mb-3 flex items-center space-x-2 sm:space-x-3">
                <span class="text-2xl sm:text-3xl lg:text-4xl">📊</span>
                <span class="bg-gradient-to-r from-[#446638] to-[#2d4a26] bg-clip-text text-transparent">Laporan Penjualan</span>
            </h1>
            <div class="w-16 sm:w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full"></div>
        </div>

        <!-- Alert Success -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 rounded-xl p-4 shadow-lg animate-scaleIn delay-200">
            <div class="flex items-start space-x-3">
                <span class="text-xl sm:text-2xl flex-shrink-0">✓</span>
                <div class="flex-1">
                    <p class="font-bold text-green-800 text-sm sm:text-base">Berhasil!</p>
                    <p class="text-green-700 text-xs sm:text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Alert Info -->
        @if(session('info'))
        <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 rounded-xl p-4 shadow-lg animate-scaleIn delay-200">
            <div class="flex items-start space-x-3">
                <span class="text-xl sm:text-2xl flex-shrink-0">ℹ️</span>
                <div class="flex-1">
                    <p class="font-bold text-blue-800 text-sm sm:text-base">Informasi</p>
                    <p class="text-blue-700 text-xs sm:text-sm">{{ session('info') }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Form Generate Laporan -->
        <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl p-4 sm:p-6 lg:p-8 mb-6 sm:mb-8 animate-scaleIn delay-300">
            <h2 class="text-lg sm:text-xl lg:text-2xl font-bold mb-4 sm:mb-6 text-[#1f472b] flex items-center space-x-2">
                <span>📅</span>
                <span>Generate Laporan</span>
            </h2>
            
            <form action="{{ route('admin.reports.generate') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                    <div class="space-y-2">
                        <label class="block font-semibold text-gray-700 text-xs sm:text-sm lg:text-base">Pilih Tanggal</label>
                        <input type="date" 
                               name="report_date" 
                               id="report_date"
                               class="w-full px-3 sm:px-4 py-2 sm:py-3 border-2 border-gray-200 rounded-lg sm:rounded-xl focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all text-sm sm:text-base"
                               required>
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-[#1f472b] font-bold px-4 sm:px-6 py-2 sm:py-3 rounded-lg sm:rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1 active:scale-95 text-sm sm:text-base">
                            🔍 Generate Laporan
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Laporan Result -->
        @if(isset($report))
        <div class="space-y-4 sm:space-y-6 lg:space-y-8">
            
            <!-- Header Laporan -->
            <div class="bg-gradient-to-r from-[#446638] to-[#2d4a26] text-white rounded-2xl sm:rounded-3xl shadow-xl p-4 sm:p-6 lg:p-8 animate-fadeInUp delay-400">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 sm:gap-4">
                    <div>
                        <h3 class="text-lg sm:text-xl lg:text-2xl font-bold mb-1 sm:mb-2">Laporan Penjualan</h3>
                        <p class="text-yellow-300 text-xs sm:text-sm lg:text-base font-semibold">
                            Tanggal: {{ $report->report_date ? \Carbon\Carbon::parse($report->report_date)->format('d M Y') : 'Tidak Diketahui' }}
                        </p>
                    </div>
                    <button onclick="window.print()" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-3 sm:px-4 lg:px-6 py-2 sm:py-2.5 lg:py-3 rounded-lg sm:rounded-xl font-semibold transition-all duration-200 flex items-center space-x-2 text-xs sm:text-sm lg:text-base w-full sm:w-auto justify-center">
                        <span>🖨️</span>
                        <span>Print</span>
                    </button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 animate-fadeInUp delay-500">
                <!-- Total Transaksi -->
                <div class="stat-card bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl sm:rounded-3xl shadow-lg p-4 sm:p-6 lg:p-8">
                    <div class="flex items-start justify-between mb-3 sm:mb-4">
                        <div class="bg-blue-500 text-white p-2 sm:p-3 lg:p-4 rounded-xl sm:rounded-2xl shadow-lg">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-gray-600 font-semibold mb-1 sm:mb-2 text-xs sm:text-sm lg:text-base">Total Transaksi</h4>
                    <p class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl font-bold text-blue-700">{{ $report->total_transactions }}</p>
                </div>

                <!-- Total Pendapatan -->
                <div class="stat-card bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-200 rounded-2xl sm:rounded-3xl shadow-lg p-4 sm:p-6 lg:p-8">
                    <div class="flex items-start justify-between mb-3 sm:mb-4">
                        <div class="bg-green-500 text-white p-2 sm:p-3 lg:p-4 rounded-xl sm:rounded-2xl shadow-lg">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 lg:w-8 lg:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <h4 class="text-gray-600 font-semibold mb-1 sm:mb-2 text-xs sm:text-sm lg:text-base">Total Pendapatan</h4>
                    <p class="text-xl sm:text-2xl lg:text-3xl xl:text-4xl font-bold text-green-700">Rp {{ number_format($report->total_revenue, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Tabel Penjualan per Produk -->
            <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl overflow-hidden animate-fadeInUp delay-600">
                <div class="bg-gradient-to-r from-[#446638] to-[#2d4a26] px-4 sm:px-6 lg:px-8 py-4 sm:py-5 lg:py-6">
                    <h3 class="text-lg sm:text-xl lg:text-2xl font-bold text-white flex items-center space-x-2">
                        <span>📦</span>
                        <span>Penjualan per Produk</span>
                    </h3>
                </div>

                <div class="p-3 sm:p-4 lg:p-6 xl:p-8">
                    @if($report->product_sales && json_decode($report->product_sales, true))
                    <!-- Table Container with Horizontal Scroll -->
                    <div class="table-container">
                        <table class="w-full min-w-[500px]">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th class="text-left py-3 sm:py-4 px-2 sm:px-3 lg:px-4 font-bold text-[#446638] text-xs sm:text-sm lg:text-base">Produk</th>
                                    <th class="text-center py-3 sm:py-4 px-2 sm:px-3 lg:px-4 font-bold text-[#446638] text-xs sm:text-sm lg:text-base">Jumlah Terjual</th>
                                    <th class="text-right py-3 sm:py-4 px-2 sm:px-3 lg:px-4 font-bold text-[#446638] text-xs sm:text-sm lg:text-base">Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach(json_decode($report->product_sales, true) as $product => $data)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="py-3 sm:py-4 px-2 sm:px-3 lg:px-4">
                                        <span class="font-semibold text-gray-800 text-xs sm:text-sm lg:text-base break-words">{{ $product }}</span>
                                    </td>
                                    <td class="py-3 sm:py-4 px-2 sm:px-3 lg:px-4 text-center">
                                        <span class="inline-block bg-blue-100 text-blue-800 px-2 sm:px-3 lg:px-4 py-1 sm:py-1.5 lg:py-2 rounded-full font-bold text-xs sm:text-sm lg:text-base">{{ $data['quantity'] }}</span>
                                    </td>
                                    <td class="py-3 sm:py-4 px-2 sm:px-3 lg:px-4 text-right">
                                        <span class="font-bold text-green-600 text-xs sm:text-sm lg:text-base xl:text-lg">Rp {{ number_format($data['revenue'], 0, ',', '.') }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Scroll Hint -->
                    <div class="mt-3 sm:mt-4 text-center text-xs text-gray-500 sm:hidden">
                        ← Geser tabel untuk melihat lebih banyak →
                    </div>
                    @else
                    <!-- Empty Product Sales -->
                    <div class="text-center py-8 sm:py-12">
                        <svg class="w-16 h-16 sm:w-20 sm:h-20 mx-auto text-gray-300 mb-3 sm:mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-gray-500 text-sm sm:text-base">Belum ada data penjualan produk.</p>
                    </div>
                    @endif
                </div>
            </div>

        </div>
        @else
        <!-- Empty State - Belum ada laporan -->
        <div class="text-center py-12 sm:py-16 lg:py-20 animate-scaleIn delay-400">
            <div class="bg-white rounded-2xl sm:rounded-3xl shadow-xl p-8 sm:p-12 lg:p-16 max-w-lg mx-auto">
                <div class="mb-4 sm:mb-6">
                    <svg class="w-24 h-24 sm:w-32 sm:h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-700 mb-2 sm:mb-3">Belum Ada Laporan</h3>
                <p class="text-gray-500 text-sm sm:text-base mb-6 sm:mb-8">Silakan generate laporan untuk tanggal tertentu menggunakan form di atas.</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Print Styles -->
    <style media="print">
        @media print {
            body {
                background: white !important;
            }
            body::before {
                display: none !important;
            }
            .no-print, a[href*="previous"] {
                display: none !important;
            }
            .pt-8, .pt-12 {
                padding-top: 1rem !important;
            }
            .stat-card {
                break-inside: avoid;
            }
            table {
                break-inside: avoid;
            }
        }
    </style>
</body>
</html>