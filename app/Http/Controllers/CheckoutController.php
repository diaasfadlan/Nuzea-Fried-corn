<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $products = Product::whereIn('id', array_keys($cart))->get();
        return view('user.checkout', compact('cart', 'products'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|string|in:QRIS,COD',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong!');
        }

        $total = 0;
        foreach ($cart as $id => $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Debug: Check what we're trying to insert
        $data = [
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'metode_pembayaran' => $request->metode_pembayaran,
            'total' => $total,
            'status' => 'pending',
        ];

        \Log::info('Creating transaction with data:', $data);

        $transaction = Transaction::create($data);

        // Create transaction details
        foreach ($cart as $productId => $item) {
            \App\Models\TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['price'] * $item['quantity']
            ]);
        }

        session()->forget('cart'); // kosongkan keranjang setelah checkout

        return redirect()->route('checkout.success', $transaction->id);
    }

    public function success($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('user.checkout_success', compact('transaction'));
    }
}
