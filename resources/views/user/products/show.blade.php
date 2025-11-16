<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name ?? 'Produk' }} | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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
    </style>
</head>
<body class="bg-[#f3f7f4] text-[#1f472b] font-sans relative overflow-x-hidden">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-[#446638] shadow-md z-50">
        <div class="max-w-7xl mx-auto px-10 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/Group 9.png') }}" alt="Nuzea Logo" class="h-9 w-auto">
                <span class="font-bold text-xl text-white">Nuzea Fried Corn</span>
            </div>

            <div class="flex items-center space-x-12 font-medium text-white">
                <a href="{{ route('dashboard') }}" class="hover:text-yellow-300 transition">Home</a>
                <a href="{{ route('products.index') }}" class="text-yellow-300 font-semibold">Product</a>
                <a href="{{ route('profile.edit') }}" class="hover:text-yellow-300 transition">Profile</a>
                <a href="#contact" class="hover:text-yellow-300 transition">Contact</a>
            </div>

            <!-- Keranjang -->
            <div class="relative">
                <a href="{{ route('cart.index') }}" id="cart-icon" class="relative text-3xl"> <!-- diperbesar -->
                    🛒
                    <span id="cart-count" class="absolute -top-2 -right-3 bg-yellow-400 text-[#1f472b] font-bold text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        {{ session('cart') ? count(session('cart')) : 0 }}
                    </span>
                </a>
            </div>

            
        </div>
    </nav>

    <!-- DETAIL PRODUK -->
    <section class="pt-28 pb-8 max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-10">
        <!-- Gambar -->
        <div id="product-image" class="relative">
            @if($product->image && file_exists(public_path('storage/' . $product->image)))
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-[400px] object-cover rounded-lg shadow-lg">
            @else
                <div class="w-full h-[400px] bg-gray-200 rounded-lg flex items-center justify-center text-gray-500">
                    Gambar tidak tersedia
                </div>
            @endif
        </div>

        <!-- Info Produk -->
        <div class="space-y-4">
            <div>
                <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
                <p class="text-[#446638] font-bold text-2xl">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <p class="text-gray-600">Stok: <strong>{{ $product->stock }}</strong></p>
            </div>

            <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>

            <form id="addToCartForm" action="{{ route('cart.add') }}" method="POST" class="mt-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit"
                        class="bg-yellow-400 hover:bg-yellow-500 text-[#1f472b] font-semibold px-6 py-3 rounded-lg transition flex items-center space-x-2">
                    <span>Tambah ke Keranjang</span>
                    <span>🛒</span>
                </button>
            </form>
        </div>
    </section>

    <!-- ULASAN -->
    <section class="max-w-5xl mx-auto px-6 pb-20">
        <h2 class="text-2xl font-bold mb-6">⭐ Ulasan & Rating</h2>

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
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
                    <h3 class="text-xl font-bold mb-4">Beri Rating & Review</h3>
                    <form action="{{ route('products.review.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="transaction_id" value="{{ request('transaction_id') }}">
                        <div class="mb-4">
                            <label class="block font-semibold mb-2">Rating:</label>
                            <div class="flex space-x-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="hidden">
                                    <label for="star{{ $i }}" class="text-2xl cursor-pointer text-gray-300 hover:text-yellow-400">★</label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block font-semibold mb-2">Review:</label>
                            <textarea name="review" rows="4" class="w-full border rounded-md p-3 focus:ring-2 focus:ring-yellow-400 focus:border-transparent" placeholder="Tulis ulasan Anda..." required></textarea>
                        </div>
                        <button type="submit" class="bg-yellow-400 text-[#1f472b] font-semibold px-6 py-2 rounded-lg hover:bg-yellow-500 transition">
                            Kirim Review
                        </button>
                    </form>
                </div>
            @endif
        @endif

        @if($reviews->isEmpty())
            <p class="text-gray-600">Belum ada ulasan untuk produk ini.</p>
        @else
            <div class="space-y-6">
                @foreach($reviews as $review)
                    <div class="bg-white shadow p-5 rounded-lg">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-semibold">{{ $review->user->name ?? 'Pengguna' }}</span>
                            <span class="text-yellow-400">
                                @for($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </span>
                        </div>
                        <p class="text-gray-700">{{ $review->review }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <script>
    document.getElementById('addToCartForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const img = document.querySelector('#product-image img');
        const cartIcon = document.querySelector('#cart-icon');
        const countEl = document.querySelector('#cart-count');

        try {
            let response = await fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
            });

            if (!response.ok) return;

            // animasi produk terbang ke keranjang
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
                cartIcon.classList.add('bounce'); // bounce anim
                setTimeout(() => cartIcon.classList.remove('bounce'), 500);
            }, 800);

            // update jumlah keranjang
            const current = parseInt(countEl.textContent || 0);
            countEl.textContent = current + 1;

        } catch (err) {
            console.error(err);
        }
    });
    </script>

</body>
</html>
