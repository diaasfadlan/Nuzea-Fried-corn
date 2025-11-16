<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransactionController extends Controller
{
    // 🛒 Tambah produk ke keranjang
    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $cart = session()->get('cart', []);

        if (!isset($cart[$productId])) {
            $cart[$productId] = ['quantity' => 1];
        } else {
            $cart[$productId]['quantity']++;
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart_count' => count($cart)
        ]);
    }

    // 🧺 Lihat isi keranjang
    public function cartIndex()
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get();
        return view('user.cart.index', compact('products', 'cart'));
    }

    // ❌ Hapus item dari keranjang
    public function removeFromCart($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    // 🧾 Form checkout
    public function checkoutForm()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get();

        return view('user.checkout.form', compact('products', 'cart'));
    }

    // 💰 Simpan transaksi
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|string',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong!');
        }

        $total = 0;
        foreach ($cart as $id => $item) {
            $product = Product::findOrFail($id);
            $total += $product->price * $item['quantity'];
        }

        // Simpan transaksi utama
        $transaksi = Transaction::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'metode_pembayaran' => $request->metode_pembayaran,
            'total' => $total,
            'status' => 'pending',
            'created_at' => Carbon::now(),
        ]);

        // Simpan detail item
        foreach ($cart as $id => $item) {
            $product = Product::findOrFail($id);
            TransactionItem::create([
                'transaction_id' => $transaksi->id,
                'product_id' => $product->id,
                'jumlah' => $item['quantity'],
                'harga' => $product->price,
            ]);
        }

        // Kosongkan keranjang
        session()->forget('cart');

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil disimpan, silakan lakukan pembayaran.');
    }

    // 📜 Riwayat transaksi user (hanya yang paid)
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->where('status', 'paid')
            ->latest()
            ->get();
        return view('user.transactions.index', compact('transactions'));
    }
}
