<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalesReport;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SalesReportController extends Controller
{
    public function index()
    {
        // Ambil laporan penjualan hari ini
        $today = Carbon::today();
        $report = SalesReport::where('report_date', $today->toDateString())->first();

        if (!$report) {
            // Jika belum ada, generate laporan hari ini
            $report = $this->generateDailyReport($today);
        }

        return view('admin.reports.index', compact('report'));
    }

    public function generate(Request $request)
    {
        $date = $request->get('report_date', Carbon::today()->toDateString());
        $reportDate = Carbon::parse($date);

        // Cek apakah laporan sudah ada
        $existingReport = SalesReport::where('report_date', $reportDate->toDateString())->first();
        if ($existingReport) {
            return redirect()->back()->with('info', 'Laporan untuk tanggal tersebut sudah ada.');
        }

        $report = $this->generateDailyReport($reportDate);

        return redirect()->back()->with('success', 'Laporan berhasil dibuat.');
    }

    private function generateDailyReport(Carbon $date)
    {
        // Ambil transaksi yang sudah paid pada tanggal tersebut
        $transactions = Transaction::whereDate('created_at', $date)
            ->where('status', 'paid')
            ->with('transactionDetails.product')
            ->get();

        $totalTransactions = $transactions->count();
        $totalRevenue = $transactions->sum('total');

        // Hitung penjualan per produk
        $productSales = [];
        foreach ($transactions as $transaction) {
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
        }

        // Simpan ke database
        $report = SalesReport::create([
            'report_date' => $date->toDateString(),
            'total_transactions' => $totalTransactions,
            'total_revenue' => $totalRevenue,
            'product_sales' => json_encode($productSales)
        ]);

        return $report;
    }
}
