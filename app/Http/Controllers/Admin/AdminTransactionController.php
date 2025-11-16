<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\SalesReport;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // pastikan sudah install barryvdh/laravel-dompdf

class AdminTransactionController extends Controller
{
    // Tampilkan semua transaksi
    public function index()
    {
        $transactions = Transaction::with('user')->latest()->get();
        return view('admin.transactions.index', compact('transactions'));
    }

    // Verifikasi transaksi + generate struk + kurangi stok
    public function verify($id)
    {
        $transaction = Transaction::findOrFail($id);

        // Ubah status jadi paid
        $transaction->update(['status' => 'paid']);

        // Kurangi stok produk berdasarkan detail transaksi
        foreach ($transaction->transactionDetails as $detail) {
            $product = $detail->product;
            if ($product) {
                $product->decrement('stock', $detail->quantity);
            }
        }

        // Generate PDF struk
        $pdf = Pdf::loadView('admin.transactions.receipt', compact('transaction'));
        $fileName = 'struk_' . $transaction->id . '.pdf';
        $path = 'receipts/' . $fileName;

        Storage::disk('public')->put($path, $pdf->output());

        // Simpan lokasi file PDF ke DB
        $transaction->update(['payment_proof' => $path]);

        // Update atau buat laporan penjualan harian
        $this->updateDailySalesReport($transaction);

        return redirect()->back()->with('success', 'Transaksi berhasil diverifikasi, stok dikurangi, struk dibuat, dan laporan penjualan diperbarui!');
    }

    private function updateDailySalesReport(Transaction $transaction)
    {
        $reportDate = $transaction->created_at->toDateString();

        // Cari laporan harian yang sudah ada
        $report = SalesReport::where('report_date', $reportDate)->first();

        if ($report) {
            // Update laporan yang sudah ada
            $currentTransactions = $report->total_transactions + 1;
            $currentRevenue = $report->total_revenue + $transaction->total;

            // Update penjualan per produk
            $productSales = json_decode($report->product_sales, true) ?? [];
            foreach ($transaction->transactionDetails as $detail) {
                $productName = $detail->product->name ?? 'Produk Tidak Ditemukan';
                if (!isset($productSales[$productName])) {
                    $productSales[$productName] = [
                        'quantity' => 0,
                        'revenue' => 0
                    ];
                }
                $productSales[$productName]['quantity'] += $detail->quantity;
                $productSales[$productName]['revenue'] += $detail->subtotal;
            }

            $report->update([
                'total_transactions' => $currentTransactions,
                'total_revenue' => $currentRevenue,
                'product_sales' => json_encode($productSales)
            ]);
        } else {
            // Buat laporan baru
            $totalTransactions = 1;
            $totalRevenue = $transaction->total;

            // Hitung penjualan per produk
            $productSales = [];
            foreach ($transaction->transactionDetails as $detail) {
                $productName = $detail->product->name ?? 'Produk Tidak Ditemukan';
                if (!isset($productSales[$productName])) {
                    $productSales[$productName] = [
                        'quantity' => 0,
                        'revenue' => 0
                    ];
                }
                $productSales[$productName]['quantity'] += $detail->quantity;
                $productSales[$productName]['revenue'] += $detail->subtotal;
            }

            SalesReport::create([
                'report_date' => $reportDate,
                'total_transactions' => $totalTransactions,
                'total_revenue' => $totalRevenue,
                'product_sales' => json_encode($productSales)
            ]);
        }
    }
}
