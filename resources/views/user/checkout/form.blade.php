<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f3f7f4] text-[#1f472b] font-sans">

<section class="pt-28 pb-20 max-w-5xl mx-auto px-6">
    <h1 class="text-3xl font-bold mb-8">🧾 Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST" class="bg-white shadow rounded-lg p-6 space-y-4">
        @csrf
        <div>
            <label class="font-semibold block mb-1">Nama Lengkap</label>
            <input type="text" name="nama" value="{{ Auth::user()->name }}"
                   class="w-full border rounded-md p-2" required>
        </div>

        <div>
            <label class="font-semibold block mb-1">Alamat Pengiriman</label>
            <textarea name="alamat" rows="3" class="w-full border rounded-md p-2" required></textarea>
        </div>

        <div>
            <label class="font-semibold block mb-1">Metode Pembayaran</label>
            <select name="metode_pembayaran" class="w-full border rounded-md p-2" required>
                <option value="">Pilih</option>
                <option value="QRIS">QRIS</option>
                <option value="COD">Cash on Delivery (COD)</option>
            </select>
        </div>

        <div class="mt-6">
            <h3 class="font-semibold mb-2">Ringkasan Pesanan</h3>
            <div class="bg-gray-50 p-4 rounded-lg">
                @php $total = 0; @endphp
                @foreach($cart as $id => $item)
                    @php
                        $product = \App\Models\Product::find($id);
                        $subtotal = $item['quantity'] * $item['price'];
                        $total += $subtotal;
                    @endphp
                    <div class="flex justify-between py-1">
                        <span>{{ $product->name }} ({{ $item['quantity'] }}x)</span>
                        <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <hr class="my-2">
                <div class="flex justify-between font-semibold">
                    <span>Total Pembayaran</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="mt-6 text-right">
            <button type="submit" class="bg-yellow-400 text-[#1f472b] font-semibold px-6 py-2 rounded-lg hover:bg-yellow-500">
                Selesaikan Pembelian
            </button>
        </div>
    </form>
</section>

</body>
</html>
