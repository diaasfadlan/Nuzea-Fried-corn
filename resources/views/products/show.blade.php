<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name ?? 'Produk' }} | Nuzea Fried Corn</title>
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

        /* Animasi produk terbang */
        .fly-img {
            position: fixed;
            z-index: 9999;
            transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        /* Bounce animasi di ikon keranjang */
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }
        .bounce {
            animation: bounce 0.5s;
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
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi Slide In dari kiri */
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

        /* Animasi Slide In dari kanan */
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

        .animate-slideDown {
            animation: slideDown 0.6s ease-out forwards;
        }

        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out forwards;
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
        .delay-700 { animation-delay: 0.7s; }
        .delay-800 { animation-delay: 0.8s; }
        .delay-900 { animation-delay: 0.9s; }

        /* Hover effect untuk gambar produk */
        .product-image-container {
            overflow: hidden;
            border-radius: 1rem;
            position: relative;
        }

        .product-image-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(68, 102, 56, 0.1), rgba(255, 215, 0, 0.1));
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 1;
        }

        .product-image-container:hover::before {
            opacity: 1;
        }

        .product-image-container img {
            transition: transform 0.5s ease;
        }

        .product-image-container:hover img {
            transform: scale(1.05);
        }

        /* Star rating hover effect */
        .star-label {
            transition: all 0.2s ease;
        }

        .star-label:hover {
            transform: scale(1.2);
        }

        /* Review card animation */
        .review-card {
            transition: all 0.3s ease;
        }

        .review-card:hover {
            transform: translateX(8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Button pulse effect */
        @keyframes pulse-glow {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(250, 204, 21, 0.7);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(250, 204, 21, 0);
            }
        }

        .btn-cart {
            animation: pulse-glow 2s infinite;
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
<body class="text-[#1f472b] font-sans relative overflow-x-hidden">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-gradient-to-r from-[#446638] to-[#2d4a26] shadow-lg z-50 animate-slideDown">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 py-3 sm:py-4">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-8 sm:h-9 w-auto">
                    <span class="font-bold text-base sm:text-xl text-white whitespace-nowrap">Nuzea Fried Corn</span>
                </div>

                <!-- Desktop Menu & Cart -->
                <div class="hidden md:flex items-center space-x-8 lg:space-x-12 font-medium text-white">
                    <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition duration-200">Home</a>
                    <a href="{{ route('products.index') }}" class="text-yellow-300 font-semibold">Product</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-yellow-300 transition duration-200">Profile</a>
                    <a href="{{ route('contact') }}" class="hover:text-yellow-300 transition duration-200">Contact</a>
                </div>

                <!-- Mobile: Cart & Hamburger -->
                <div class="flex items-center space-x-3 md:hidden">
                    <!-- Cart Icon Mobile -->
                    <a href="{{ route('cart.index') }}" id="cart-icon-mobile" class="relative text-2xl hover:scale-110 transition-transform duration-200 z-50">
                        🛒
                        <span class="cart-count absolute -top-2 -right-3 bg-yellow-400 text-[#1f472b] font-bold text-xs rounded-full w-5 h-5 flex items-center justify-center shadow-lg">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>

                    <!-- Hamburger Menu -->
                    <button id="mobile-menu-btn" class="text-white focus:outline-none z-50">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

                <!-- Desktop: Cart -->
                <div class="hidden md:flex items-center space-x-4">
                    <!-- Cart Icon Desktop -->
                    <a href="{{ route('cart.index') }}" id="cart-icon" class="relative text-3xl hover:scale-110 transition-transform duration-200">
                        🛒
                        <span class="cart-count absolute -top-2 -right-3 bg-yellow-400 text-[#1f472b] font-bold text-xs rounded-full w-5 h-5 flex items-center justify-center shadow-lg">
                            {{ session('cart') ? count(session('cart')) : 0 }}
                        </span>
                    </a>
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

    <!-- DETAIL PRODUK -->
    <section class="pt-24 sm:pt-28 lg:pt-32 pb-8 sm:pb-12 max-w-6xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 lg:gap-12">
            <!-- Gambar -->
            <div id="product-image" class="product-image-container animate-slideInLeft delay-300">
                @if($product->image && file_exists(public_path('storage/' . $product->image)))
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-64 sm:h-80 md:h-96 lg:h-[450px] object-cover rounded-2xl shadow-2xl">
                @else
                    <div class="w-full h-64 sm:h-80 md:h-96 lg:h-[450px] bg-gradient-to-br from-gray-200 to-gray-300 rounded-2xl flex items-center justify-center text-gray-500 shadow-xl">
                        <div class="text-center px-4">
                            <svg class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-sm sm:text-base">Gambar tidak tersedia</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Info Produk -->
            <div class="space-y-4 sm:space-y-6 animate-slideInRight delay-400">
                <div class="flex items-start justify-between gap-3">
                    <div class="space-y-2 flex-1">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#1f472b] leading-tight">{{ $product->name }}</h1>
                        <div class="flex items-baseline space-x-2">
                            <p class="text-[#446638] font-bold text-2xl sm:text-3xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="text-gray-600 text-sm sm:text-base">Stok:</span>
                            <span class="bg-green-100 text-green-800 px-2 sm:px-3 py-1 rounded-full text-xs sm:text-sm font-semibold">
                                {{ $product->stock }} tersedia
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('products.index') }}"
                       class="text-xs sm:text-sm bg-white text-[#1f472b] px-3 sm:px-4 py-2 rounded-lg shadow-md hover:shadow-lg transition duration-200 flex items-center space-x-1 hover:-translate-x-1 whitespace-nowrap">
                        <span>&larr;</span>
                        <span>Kembali</span>
                    </a>
                </div>

                <div class="bg-white/50 backdrop-blur-sm p-4 sm:p-6 rounded-2xl shadow-lg">
                    <h3 class="font-semibold text-base sm:text-lg mb-3 text-[#446638]">Deskripsi Produk</h3>
                    <p class="text-gray-700 leading-relaxed text-sm sm:text-base">{{ $product->description }}</p>
                </div>

                <form id="addToCartForm" action="{{ route('cart.add') }}" method="POST" class="mt-6 sm:mt-8 animate-fadeIn delay-600">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit"
                            class="btn-cart w-full bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-[#1f472b] font-bold text-base sm:text-lg px-6 sm:px-8 py-3 sm:py-4 rounded-xl transition-all duration-200 flex items-center justify-center space-x-2 sm:space-x-3 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <span>Tambah ke Keranjang</span>
                        <span class="text-xl sm:text-2xl">🛒</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- ULASAN -->
    <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-12 sm:pb-16 lg:pb-20 relative z-10">
        <div class="mb-6 sm:mb-8 animate-fadeIn delay-700">
            <h2 class="text-2xl sm:text-3xl font-bold mb-2 flex items-center space-x-2">
                <span>⭐</span>
                <span>Ulasan & Rating</span>
            </h2>
            <div class="w-16 sm:w-20 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full"></div>
        </div>

        <!-- Form Review -->
        @if(Auth::check())
            @php
                $userHasReviewed = $reviews->where('user_id', Auth::id())->isNotEmpty();
                $userHasPurchased = Auth::user()->transactions()
                    ->where('status', 'paid')
                    ->whereHas('transactionDetails', function($q) use ($product) {
                        $q->where('product_id', $product->id);
                    })
                    ->exists();
            @endphp

            @if($userHasPurchased && !$userHasReviewed)
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 border-2 border-blue-200 rounded-2xl p-5 sm:p-8 mb-8 sm:mb-10 shadow-lg animate-scaleIn delay-800">
                    <h3 class="text-xl sm:text-2xl font-bold mb-4 sm:mb-6 text-blue-900">✨ Beri Rating & Review</h3>
                    <form action="{{ route('products.review.store', $product->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="transaction_id" value="{{ request('transaction_id') }}">
                        <div class="mb-4 sm:mb-6">
                            <label class="block font-semibold mb-3 text-gray-700 text-sm sm:text-base">Rating:</label>
                            <div class="flex space-x-1 sm:space-x-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="hidden" required>
                                    <label for="star{{ $i }}" class="text-3xl sm:text-4xl cursor-pointer text-gray-300 hover:text-yellow-400 star-label" data-rating="{{ $i }}">★</label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-4 sm:mb-6">
                            <label class="block font-semibold mb-3 text-gray-700 text-sm sm:text-base">Review:</label>
                            <textarea name="review" rows="4" class="w-full border-2 border-gray-200 rounded-xl p-3 sm:p-4 text-sm sm:text-base focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400 transition-all" placeholder="Bagikan pengalaman Anda dengan produk ini..." required></textarea>
                        </div>
                        <button type="submit" class="w-full sm:w-auto bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-[#1f472b] font-bold text-base sm:text-lg px-6 sm:px-8 py-2.5 sm:py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
                            Kirim Review
                        </button>
                    </form>
                </div>
            @endif
        @endif

        @if($reviews->isEmpty())
            <div class="text-center py-8 sm:py-12 animate-fadeIn delay-900">
                <div class="bg-white rounded-2xl shadow-lg p-8 sm:p-10 max-w-md mx-auto">
                    <div class="text-5xl sm:text-6xl mb-4">💬</div>
                    <p class="text-gray-600 text-base sm:text-lg">Belum ada ulasan untuk produk ini.</p>
                    <p class="text-gray-500 text-xs sm:text-sm mt-2">Jadilah yang pertama memberikan review!</p>
                </div>
            </div>
        @else
            <div class="space-y-4 sm:space-y-5">
                @foreach($reviews as $index => $review)
                    <div class="review-card bg-white shadow-md hover:shadow-xl p-4 sm:p-6 rounded-2xl border border-gray-100 animate-fadeIn" style="animation-delay: {{ 0.9 + ($index * 0.1) }}s; opacity: 0;">
                        <div class="flex justify-between items-start mb-3 gap-3">
                            <div class="flex items-center space-x-2 sm:space-x-3 flex-1 min-w-0">
                                <div class="w-8 h-8 sm:w-10 sm:h-10 bg-gradient-to-br from-[#446638] to-[#2d4a26] rounded-full flex items-center justify-center text-white font-bold text-sm sm:text-lg flex-shrink-0">
                                    {{ substr($review->user->name ?? 'U', 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-sm sm:text-lg text-gray-800 block truncate">{{ $review->user->name ?? 'Pengguna' }}</span>
                                    <div class="text-yellow-400 text-base sm:text-lg">
                                        @for($i = 1; $i <= 5; $i++)
                                            <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs text-gray-400 whitespace-nowrap flex-shrink-0">
                                {{ $review->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p class="text-gray-700 leading-relaxed text-sm sm:text-base pl-0 sm:pl-13">{{ $review->review }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('active');
        });
    }

    // Star rating functionality
    document.querySelectorAll('.star-label').forEach(label => {
        label.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            const radio = document.getElementById('star' + rating);
            if (radio) {
                radio.checked = true;

                // Update star colors
                document.querySelectorAll('.star-label').forEach((star, index) => {
                    if (index < rating) {
                        star.classList.remove('text-gray-300');
                        star.classList.add('text-yellow-400');
                    } else {
                        star.classList.remove('text-yellow-400');
                        star.classList.add('text-gray-300');
                    }
                });
            }
        });
    });

    // Add to cart functionality
    const addToCartForm = document.getElementById('addToCartForm');
    if (addToCartForm) {
        addToCartForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const img = document.querySelector('#product-image img');
            const cartIcon = document.querySelector('#cart-icon') || document.querySelector('#cart-icon-mobile');
            const countEls = document.querySelectorAll('.cart-count');

            try {
                let response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
                });

                if (!response.ok) {
                    console.error('Failed to add to cart');
                    return;
                }

                // animasi produk terbang ke keranjang (hanya jika ada gambar)
                if (img && cartIcon) {
                    const clone = img.cloneNode(true);
                    const rect = img.getBoundingClientRect();
                    clone.classList.add('fly-img');
                    clone.style.left = rect.left + 'px';
                    clone.style.top = rect.top + 'px';
                    clone.style.width = rect.width + 'px';
                    clone.style.height = rect.height + 'px';
                    document.body.appendChild(clone);

                    const cartRect = cartIcon.getBoundingClientRect();
                    setTimeout(() => {
                        clone.style.left = cartRect.left + 'px';
                        clone.style.top = cartRect.top + 'px';
                        clone.style.width = '40px';
                        clone.style.height = '40px';
                        clone.style.opacity = '0.5';
                    }, 100);

                    setTimeout(() => {
                        clone.remove();
                        cartIcon.classList.add('bounce');
                        setTimeout(() => cartIcon.classList.remove('bounce'), 500);
                    }, 800);
                }

                // update jumlah keranjang (both mobile and desktop)
                countEls.forEach(countEl => {
                    const current = parseInt(countEl.textContent || 0);
                    countEl.textContent = current + 1;
                });

                // Success feedback
                const button = this.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;
                button.innerHTML = '<span>✓ Ditambahkan!</span>';
                button.classList.add('bg-green-500');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('bg-green-500');
                }, 2000);

            } catch (err) {
                console.error('Error adding to cart:', err);
                alert('Gagal menambahkan ke keranjang. Silakan coba lagi.');
            }
        });
    }
    </script>

</body>
</html>