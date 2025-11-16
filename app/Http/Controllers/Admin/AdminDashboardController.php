<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Constructor — memastikan hanya admin yang bisa akses.
     */
    public function __construct()
    {
        // Pastikan user sudah login dan memiliki role admin
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Halaman utama dashboard admin.
     */
    public function index()
    {
        $admin = Auth::user();
        
        // Get statistics from database
        $totalProducts = \App\Models\Product::count();
        
        $totalUsers = \App\Models\User::where('role', '!=', 'admin')->count();
        
        $pendingOrders = \App\Models\Transaction::where('status', 'pending')->count();
        
        $totalTransactions = \App\Models\Transaction::whereIn('status', ['paid', 'success', 'completed'])->count();
        
        return view('admin.dashboard', compact(
            'admin',
            'totalProducts',
            'totalUsers',
            'pendingOrders',
            'totalTransactions'
        ));
    }

    /**
     * Halaman manajemen produk.
     */
    public function products()
    {
        return view('admin.products');
    }

    /**
     * Halaman daftar user.
     */
    public function users()
    {
        $users = \App\Models\User::where('role', '!=', 'admin')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Hapus user.
     */
    public function deleteUser($id)
    {
        $user = \App\Models\User::findOrFail($id);

        // Pastikan tidak menghapus admin sendiri
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun admin sendiri.');
        }

        // Pastikan hanya menghapus user biasa
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun admin.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    /**
     * Halaman pesanan.
     */
    public function orders()
    {
        return view('admin.AdminTransactionController');
    }

    /**
     * Halaman laporan.
     */
    public function reports()
    {
        return view('admin.reports');
    }
}