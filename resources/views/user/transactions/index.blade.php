<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi | Nuzea Fried Corn</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f3f7f4] text-[#1f472b] font-sans">

<section class="pt-28 pb-20 max-w-6xl mx-auto px-6">
    <h1 class="text-3xl font-bold mb-8">💳 Riwayat Transaksi</h1>

    @if($transactions->isEmpty())
        <p class="text-gray-600">Belum ada transaksi.</p>
    @else
        <div class="bg-white shadow rounded-lg p-6 space-y-6">
            @foreach($transactions as $trx)
                <div class="border-b pb-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="font-semibold text-lg">{{ $trx->nama }}</h2>
                            <p class="text-gray-600 text-sm">{{ $trx->alamat }}</p>
                            <p class="text-sm">Metode: {{ $trx->metode_pembayaran }}</p>
                            <p class="text-sm">Tanggal: {{ $trx->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">Rp {{ number_format($trx->total, 0, ',', '.') }}</p>
                            <span class="text-sm text-gray-600">Status: {{ ucfirst($trx->status) }}</span>
                            @if($trx->status == 'paid')
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $trx->payment_proof) }}" target="_blank"
                                       class="inline-block bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                        📄 Lihat Struk
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

</body>
</html>
