<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mobile menu hidden by default */
        .mobile-menu {
            display: none;
        }

        .mobile-menu.active {
            display: block;
        }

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
                transform: translateY(-100%);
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

        /* Cart item hover */
        .cart-item {
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Button effects */
        .quantity-btn {
            transition: all 0.2s ease;
        }

        .quantity-btn:hover {
            transform: scale(1.1);
        }

        .quantity-btn:active {
            transform: scale(0.95);
        }

        /* Loading spinner */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Success animation */
        @keyframes successPulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .success-pulse {
            animation: successPulse 0.3s ease;
        }

        /* Empty cart animation */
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
<body class="text-[#1f472b] font-sans">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-[#446638] to-[#2d4a26] shadow-lg z-50 animate-slideDown">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-3 sm:py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2 sm:space-x-3 animate-fadeInUp delay-100">
                    <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-8 sm:h-9 w-auto">
                    <span class="font-bold text-base sm:text-xl text-white">Nuzea Fried Corn</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-12 font-medium text-white text-sm lg:text-base">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition duration-200">Home</a>
                    <a href="{{ route('products.index') }}" class="hover:text-yellow-300 transition duration-200">Product</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-yellow-300 transition duration-200">Profile</a>
                    <a href="#contact" class="hover:text-yellow-300 transition duration-200">Contact</a>
                </div>

                <div class="flex items-center space-x-3">
                    <!-- Hamburger Button - Mobile Only -->
                    <button id="hamburger" class="hamburger md:hidden flex flex-col space-y-1.5 p-2 focus:outline-none">
                        <span class="block w-6 h-0.5 bg-white"></span>
                        <span class="block w-6 h-0.5 bg-white"></span>
                        <span class="block w-6 h-0.5 bg-white"></span>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="mobile-menu md:hidden mt-4">
                <div class="flex flex-col space-y-3 pb-4">
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-yellow-300 transition duration-200 px-4 py-2 rounded-lg hover:bg-white/10">Home</a>
                    <a href="{{ route('products.index') }}" class="text-white hover:text-yellow-300 transition duration-200 px-4 py-2 rounded-lg hover:bg-white/10">Product</a>
                    <a href="{{ route('profile.edit') }}" class="text-white hover:text-yellow-300 transition duration-200 px-4 py-2 rounded-lg hover:bg-white/10">Profile</a>
                    <a href="#contact" class="text-white hover:text-yellow-300 transition duration-200 px-4 py-2 rounded-lg hover:bg-white/10">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- KONTEN -->
    <div class="pt-28 sm:pt-32 pb-12 sm:pb-20 max-w-6xl mx-auto px-4 sm:px-6 relative z-10">
        <!-- Header -->
        <div class="mb-8 sm:mb-10 animate-fadeInUp delay-300">
            <h1 class="text-3xl sm:text-4xl font-bold mb-3 flex items-center space-x-2 sm:space-x-3">
                <span class="text-3xl sm:text-4xl">🛒</span>
                <span class="bg-gradient-to-r from-[#446638] to-[#2d4a26] bg-clip-text text-transparent">Keranjang Belanja</span>
            </h1>
            <p class="text-gray-600 text-sm sm:text-lg">Periksa pesanan Anda sebelum checkout</p>
            <div class="w-16 sm:w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full mt-3"></div>
        </div>

        @if(empty($cart))
            <!-- Empty Cart -->
            <div class="text-center py-20 animate-scaleIn delay-400">
                <div class="bg-white rounded-3xl shadow-xl p-16 max-w-lg mx-auto">
                    <div class="float-anim mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-700 mb-3">Keranjang Kosong</h3>
                    <p class="text-gray-500 mb-8">Belum ada produk di keranjang Anda. Yuk, mulai belanja!</p>
                    <a href="{{ route('products.index') }}" 
                       class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-[#1f472b] font-bold px-8 py-4 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        Belanja Sekarang
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    @php $total = 0; @endphp

                    @foreach($cart as $id => $item)
                        @php 
                            $subtotal = $item['price'] * $item['quantity']; 
                            $total += $subtotal; 
                        @endphp

                        <div class="cart-item bg-white rounded-2xl shadow-lg p-6 border-2 border-transparent hover:border-yellow-400 animate-fadeInUp delay-{{ 400 + ($loop->index * 100) }}" id="item-{{ $id }}">
                            <div class="flex flex-col md:flex-row items-center gap-6">
                                <!-- Product Image -->
                                <div class="flex-shrink-0">
                                    <img src="{{ asset('storage/'.$item['image']) }}" 
                                         class="w-28 h-28 object-cover rounded-xl shadow-md" 
                                         alt="{{ $item['name'] }}">
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1 text-center md:text-left">
                                    <h3 class="font-bold text-xl text-[#1f472b] mb-2">{{ $item['name'] }}</h3>
                                    <p class="text-gray-600 font-semibold">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
                                </div>

                                <!-- Quantity Controls -->
                                <div class="flex items-center space-x-3">
                                    <button onclick="updateQuantity({{ $id }}, 'decrease')" 
                                            class="quantity-btn bg-gray-200 hover:bg-red-400 hover:text-white w-10 h-10 rounded-lg font-bold shadow-md transition-all duration-200">
                                        −
                                    </button>
                                    <span class="quantity-{{ $id }} w-16 text-center font-bold text-2xl text-[#446638]">{{ $item['quantity'] }}</span>
                                    <button onclick="updateQuantity({{ $id }}, 'increase')" 
                                            class="quantity-btn bg-gray-200 hover:bg-green-400 hover:text-white w-10 h-10 rounded-lg font-bold shadow-md transition-all duration-200">
                                        +
                                    </button>
                                </div>

                                <!-- Subtotal & Remove -->
                                <div class="flex flex-col items-center md:items-end space-y-3">
                                    <div class="subtotal-{{ $id }} text-2xl font-bold text-[#446638]">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </div>
                                    <button onclick="removeItem({{ $id }})" 
                                            class="text-red-600 hover:text-red-800 hover:scale-110 transition-all duration-200 p-2 rounded-lg hover:bg-red-50">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-3xl shadow-2xl p-8 sticky top-32 animate-slideInRight delay-500">
                        <h3 class="text-2xl font-bold mb-6 text-[#1f472b] flex items-center space-x-2">
                            <span>📋</span>
                            <span>Ringkasan Pesanan</span>
                        </h3>

                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-semibold" id="subtotal-display">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Biaya Admin</span>
                                <span class="font-semibold text-green-600">Gratis</span>
                            </div>
                            <div class="border-t-2 border-dashed border-gray-300 pt-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-xl font-bold text-[#1f472b]">Total</span>
                                    <span class="text-3xl font-bold text-[#446638]" id="total-price">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="block w-full bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-[#1f472b] font-bold text-lg px-8 py-4 rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1 text-center">
                            Lanjut ke Checkout →
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="block w-full mt-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-8 py-3 rounded-xl transition-all duration-200 text-center">
                            ← Lanjut Belanja
                        </a>

                        <!-- Promo Banner -->
                        <div class="mt-6 bg-gradient-to-r from-green-50 to-green-100 border-2 border-green-200 rounded-2xl p-4">
                            <div class="flex items-start space-x-3">
                                <span class="text-2xl">🎉</span>
                                <div>
                                    <p class="font-bold text-green-800 mb-1">Gratis Ongkir!</p>
                                    <p class="text-sm text-green-700">Untuk pembelian min. Rp 50.000</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Loading Overlay -->
    <div id="loading-overlay" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl text-center">
            <div class="loading mb-4"></div>
            <p class="text-gray-700 font-semibold">Memperbarui keranjang...</p>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed top-24 right-6 bg-white rounded-xl shadow-2xl p-4 z-50 border-l-4 border-green-500 animate-slideInRight">
        <div class="flex items-center space-x-3">
            <span class="text-2xl">✓</span>
            <p class="font-semibold text-gray-700" id="toast-message">Keranjang diperbarui!</p>
        </div>
    </div>

    <script>
        // Hamburger Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!hamburger.contains(e.target) && !mobileMenu.contains(e.target)) {
                hamburger.classList.remove('active');
                mobileMenu.classList.remove('active');
            }
        });

        // Show loading overlay
        function showLoading() {
            document.getElementById('loading-overlay').classList.remove('hidden');
        }

        // Hide loading overlay
        function hideLoading() {
            document.getElementById('loading-overlay').classList.add('hidden');
        }

        // Show toast notification
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            toastMessage.textContent = message;
            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        // Update quantity dengan AJAX
        async function updateQuantity(productId, action) {
            showLoading();
            
            try {
                const response = await fetch(`/cart/update/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ action: action })
                });

                if (response.ok) {
                    hideLoading();
                    showToast(action === 'increase' ? 'Jumlah produk bertambah!' : 'Jumlah produk berkurang!');
                    
                    // Reload halaman setelah delay singkat untuk smooth UX
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    hideLoading();
                    alert('Gagal memperbarui keranjang. Silakan coba lagi.');
                }
            } catch (error) {
                console.error('Error:', error);
                hideLoading();
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        }

        // Remove item dengan AJAX
        async function removeItem(productId) {
            if (!confirm('Yakin ingin menghapus produk ini dari keranjang?')) return;

            showLoading();

            try {
                const response = await fetch(`/cart/remove/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const result = await response.json();

                hideLoading();

                if (response.ok && result.success) {
                    showToast('Produk dihapus dari keranjang!');
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else {
                    alert('Gagal menghapus produk. Silakan coba lagi.');
                }
            } catch (error) {
                console.error('Error:', error);
                hideLoading();
                alert('Terjadi kesalahan. Silakan coba lagi.');
            }
        }
    </script>
</body>
</html>