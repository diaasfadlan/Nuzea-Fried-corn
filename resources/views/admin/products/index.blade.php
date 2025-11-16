<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | Admin Nuzea</title>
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

        /* Delay classes */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-600 { animation-delay: 0.6s; }

        /* Table row hover */
        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Product image hover */
        .product-img {
            transition: transform 0.3s ease;
        }

        .product-img:hover {
            transform: scale(1.1);
        }

        /* Success alert animation */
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
        .btn-action {
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: translateY(-2px);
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
                    <p class="text-yellow-300 text-sm">Kelola Produk</p>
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
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-4xl font-bold mb-3 flex items-center space-x-3">
                        <span class="text-4xl">📦</span>
                        <span class="bg-gradient-to-r from-[#446638] to-[#2d4a26] bg-clip-text text-transparent">Kelola Produk</span>
                    </h2>
                    <p class="text-gray-600 text-lg">Tambah, edit, atau hapus produk yang tersedia</p>
                    <div class="w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full mt-3"></div>
                </div>

                <a href="{{ route('admin.products.create') }}" 
                   class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-8 py-4 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1 flex items-center space-x-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span>Tambah Produk</span>
                </a>
            </div>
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

        <!-- Stats Card -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border-l-4 border-indigo-500 mb-8 animate-fadeInUp delay-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold mb-1">Total Produk</p>
                    <p class="text-4xl font-bold text-indigo-600">{{ $products->count() }}</p>
                </div>
                <div class="bg-indigo-100 w-16 h-16 rounded-xl flex items-center justify-center">
                    <span class="text-4xl">📦</span>
                </div>
            </div>
        </div>

        <!-- Products Grid/Table -->
        @if($products->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-20 animate-fadeInUp delay-400">
                <div class="bg-white rounded-3xl shadow-xl p-16 max-w-lg mx-auto">
                    <div class="float-anim mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-3">Belum Ada Produk</h3>
                    <p class="text-gray-500 mb-6">Mulai tambahkan produk pertama Anda!</p>
                    <a href="{{ route('admin.products.create') }}" 
                       class="inline-flex items-center space-x-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span>Tambah Produk</span>
                    </a>
                </div>
            </div>
        @else
            <!-- Products Table -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden animate-fadeInUp delay-400">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gradient-to-r from-[#446638] to-[#2d4a26] text-white">
                            <tr>
                                <th class="p-4 text-left font-bold">Gambar</th>
                                <th class="p-4 text-left font-bold">Nama Produk</th>
                                <th class="p-4 text-left font-bold">Deskripsi</th>
                                <th class="p-4 text-left font-bold">Harga</th>
                                <th class="p-4 text-center font-bold">Stok</th>
                                <th class="p-4 text-center font-bold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($products as $index => $product)
                                <tr class="hover:bg-gray-50 transition-all duration-200 animate-fadeInUp" style="animation-delay: {{ 0.5 + ($index * 0.05) }}s; opacity: 0;">
                                    <td class="p-4">
                                        <div class="w-20 h-20 rounded-xl overflow-hidden shadow-md bg-gray-100">
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" 
                                                     class="product-img w-full h-full object-cover" 
                                                     alt="{{ $product->name }}">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <p class="font-bold text-lg text-gray-800">{{ $product->name }}</p>
                                    </td>
                                    <td class="p-4">
                                        <p class="text-gray-600 text-sm max-w-xs truncate" title="{{ $product->description }}">
                                            {{ $product->description ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="p-4">
                                        <p class="font-bold text-xl text-[#446638]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </td>
                                    <td class="p-4 text-center">
                                        @if($product->stock > 10)
                                            <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-bold">
                                                {{ $product->stock }}
                                            </span>
                                        @elseif($product->stock > 0)
                                            <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm font-bold">
                                                {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-800 px-4 py-2 rounded-full text-sm font-bold">
                                                Habis
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        <div class="flex items-center justify-center space-x-2">
                                            <a href="{{ route('admin.products.edit', $product->id) }}" 
                                               class="btn-action bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-[#1f472b] px-4 py-2 rounded-xl font-bold shadow-md hover:shadow-lg transition-all duration-200 flex items-center space-x-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                            
                                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk {{ $product->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn-action bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-4 py-2 rounded-xl font-bold shadow-md hover:shadow-lg transition-all duration-200 flex items-center space-x-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    <span>Hapus</span>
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
        @endif
    </div>

</body>
</html>