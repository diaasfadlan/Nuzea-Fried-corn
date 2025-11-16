<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pembelian Berhasil | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f3f7f4] text-[#1f472b] font-sans">

<section class="pt-28 pb-20 max-w-4xl mx-auto px-6 text-center">
    <div class="bg-white shadow rounded-lg p-8">
        <h1 class="text-3xl font-bold mb-4">🎉 Pembelian Berhasil!</h1>
        <p class="text-gray-600 mb-6">Terima kasih telah berbelanja di Nuzea Fried Corn. Pesanan Anda telah diterima dan sedang diproses.</p>

        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h2 class="font-semibold mb-2">Detail Transaksi</h2>
            <p><strong>ID Transaksi:</strong> #{{ $transaction->id }}</p>
            <p><strong>Nama:</strong> {{ $transaction->nama }}</p>
            <p><strong>Alamat:</strong> {{ $transaction->alamat }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ $transaction->metode_pembayaran }}</p>
            <p><strong>Total:</strong> Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
            <p><strong>Status:</strong> {{ ucfirst($transaction->status) }}</p>
        </div>

        @if($transaction->metode_pembayaran == 'QRIS')
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-blue-800 mb-2">📱 Instruksi Pembayaran QRIS</h3>
            <p class="text-blue-700 text-sm">Silakan scan QR code berikut menggunakan aplikasi e-wallet Anda:</p>
            <div class="mt-4">
                <img src="{{ asset('images/qr_qris.png') }}" alt="QRIS Code" class="mx-auto w-48 h-48 bg-gray-200 rounded">
            </div>
            <p class="text-blue-700 text-sm mt-2">Nominal: Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
            <p class="text-blue-700 text-sm mt-2">Setelah pembayaran, kirim bukti ke WhatsApp: <a href="https://wa.me/6282323697842"</a> 082323607842</p>
        </div>
        @elseif($transaction->metode_pembayaran == 'COD')
        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-green-800 mb-2">🚚 Pembayaran di Tempat</h3>
            <p class="text-green-700 text-sm">Pesanan Anda akan dikirim ke alamat yang telah Anda berikan. Pembayaran dilakukan saat barang diterima.</p>
            <p class="text-green-700 text-sm mt-2">Siapkan uang pas untuk pembayaran. Hubungi WhatsApp untuk konfirmasi: <a href="https://wa.me/6282323697842"</a> 082323607842</p>
        </div>
        @endif

        <div class="flex justify-center space-x-4">
            <a href="{{ route('products.show', $transaction->transactionDetails->first()->product_id) }}" class="inline-block bg-blue-500 text-white font-semibold px-6 py-2 rounded-lg hover:bg-blue-600 transition">
                Beri Rating & Review
            </a>
            <a href="{{ route('dashboard') }}" class="inline-block bg-yellow-400 text-[#1f472b] font-semibold px-6 py-2 rounded-lg hover:bg-yellow-500 transition">
                Kembali ke Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="inline-block bg-gray-200 text-[#1f472b] font-semibold px-6 py-2 rounded-lg hover:bg-gray-300 transition">
                Belanja Lagi
            </a>
        </div>
    </div>
</section>

</body>
</html>
