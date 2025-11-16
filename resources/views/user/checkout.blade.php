<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f3f7f4] text-[#1f472b] font-sans">

<section class="pt-20 sm:pt-28 pb-12 sm:pb-20 max-w-5xl mx-auto px-4 sm:px-6">
    <h1 class="text-2xl sm:text-3xl font-bold mb-6 sm:mb-8">🧾 Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST" class="bg-white shadow rounded-lg p-4 sm:p-6 space-y-4 sm:space-y-6">
        @csrf

        <!-- Informasi Pengiriman -->
        <div>
            <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">📍 Informasi Pengiriman</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4">
                <div>
                    <label class="font-semibold block mb-1 text-sm sm:text-base">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', Auth::user()->name) }}"
                           class="w-full border rounded-md p-2 sm:p-3 text-sm sm:text-base focus:ring-2 focus:ring-yellow-400 focus:border-transparent" required>
                </div>
                <div class="md:col-span-2">
                    <label class="font-semibold block mb-1 text-sm sm:text-base">Alamat Pengiriman</label>
                    <textarea name="alamat" rows="3" class="w-full border rounded-md p-2 sm:p-3 text-sm sm:text-base focus:ring-2 focus:ring-yellow-400 focus:border-transparent" required
                              placeholder="Masukkan alamat lengkap pengiriman"></textarea>
                </div>
            </div>
        </div>

        <!-- Rincian Pesanan -->
        <div>
            <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">📦 Rincian Pesanan</h2>
            <div class="bg-gray-50 p-3 sm:p-4 rounded-lg">
                @php $total = 0; @endphp
                @foreach($products as $product)
                    @php
                        $qty = $cart[$product->id]['quantity'];
                        $subtotal = $qty * $product->price;
                        $total += $subtotal;
                    @endphp
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 last:border-b-0">
                        <div>
                            <span class="font-medium text-sm sm:text-base">{{ $product->name }}</span>
                            <span class="text-gray-600 text-xs sm:text-sm"> ({{ $qty }}x)</span>
                        </div>
                        <span class="font-semibold text-sm sm:text-base">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <hr class="my-3">
                <div class="flex justify-between items-center font-bold text-base sm:text-lg">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Metode Pembayaran -->
        <div>
            <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4">💳 Metode Pembayaran</h2>
            <div class="space-y-3">
                <label class="flex items-center p-3 sm:p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="metode_pembayaran" value="QRIS" required
                           class="w-4 h-4 text-yellow-400 focus:ring-yellow-400 flex-shrink-0">
                    <div class="ml-3">
                        <span class="font-medium text-sm sm:text-base">QRIS</span>
                        <p class="text-xs sm:text-sm text-gray-600">Pembayaran melalui aplikasi e-wallet (GoPay, OVO, Dana, dll)</p>
                    </div>
                </label>
                <label class="flex items-center p-3 sm:p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="metode_pembayaran" value="COD" required
                           class="w-4 h-4 text-yellow-400 focus:ring-yellow-400 flex-shrink-0">
                    <div class="ml-3">
                        <span class="font-medium text-sm sm:text-base">Cash on Delivery (COD)</span>
                        <p class="text-xs sm:text-sm text-gray-600">Bayar saat barang diterima di alamat pengiriman</p>
                    </div>
                </label>
            </div>
            <p class="text-xs sm:text-sm text-gray-500 mt-4">Jika ada kendala, hubungi kami di WhatsApp: <strong> </a>082323697842</strong></p>
        </div>

        <!-- Tombol Submit -->
        <div class="text-center sm:text-right">
            <button type="submit" class="w-full sm:w-auto bg-yellow-400 text-[#1f472b] font-semibold px-6 sm:px-8 py-3 text-sm sm:text-base rounded-lg hover:bg-yellow-500 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                Selesaikan Pembelian
            </button>
        </div>
    </form>
</section>

</body>
</html>