<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // take keranjang yang udah login
    public function index()
    {
        $carts = Cart::with('barang')
            ->where('user_id', Auth::id())
            ->get();

        $total = $carts->sum(function ($item) {
            return $item->barang->harga * $item->quantity;
        });

        return view('cart.index', compact('carts', 'total'));
    }

    // untuk tambah barang ke keranjang
    public function store(Request $request, $barangId)
    {
        $barang = Barang::findOrFail($barangId);

        if ($barang->stok < 1) {
            return back()->with('error', 'Maaf, stok barang ini sedang habis.');
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('barang_id', $barang->id)
            ->first();

        if ($cart) {
            if ($cart->quantity + 1 > $barang->stok) {
                return back()->with('error', 'Jumlah di keranjang sudah mencapai batas stok tersedia.');
            }
            $cart->increment('quantity');
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'barang_id' => $barang->id,
                'quantity' => 1,
            ]);
        }

        return back()->with('success', $barang->nama_barang . ' ditambahkan ke keranjang!');
    }

    // untuk update jumlah barang di keranjang
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $cart->barang->stok],
        ]);

        $cart->update([
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    // hapus barang dri keranjang
    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Barang dihapus dari keranjang.');
    }
}
