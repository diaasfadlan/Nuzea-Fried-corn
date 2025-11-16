<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi #{{ $transaction->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .details { margin-bottom: 10px; }
        .footer { margin-top: 30px; text-align: center; font-size: 11px; color: #777; }
    </style>
</head>
<body>
    <div class="header">
        <h2>🧾 Struk Pembelian</h2>
        <p><strong>Nuzea Fried Corn</strong></p>
        <hr>
    </div>

    <div class="details">
        <p><strong>ID Transaksi:</strong> {{ $transaction->id }}</p>
        <p><strong>Nama Pembeli:</strong> {{ $transaction->nama }}</p>
        <p><strong>Total Pembayaran:</strong> Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($transaction->status) }}</p>
        <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d M Y, H:i') }}</p>
    </div>

    <hr>
    <div class="footer">
        Terima kasih telah berbelanja di Nuzea Fried Corn 🌽 <br>
        Semoga harimu menyenangkan!
    </div>
</body>
</html>
