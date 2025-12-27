<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;

class MarketplaceController extends Controller
{
    // --- HALAMAN UTAMA ---
    public function index()
    {
        $products = Product::all();
        return view('marketplace.index', compact('products'));
    }

    // --- DETAIL PRODUK ---
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('marketplace.show', compact('product'));
    }

    // --- TAMBAH KE KERANJANG ---
    public function addToCart(Request $request, $id)
    {
        $sessionId = Session::getId(); // Ambil ID browser user

        // Cek apakah barang ini sudah ada di keranjang dia?
        $cart = Cart::where('session_id', $sessionId)->where('product_id', $id)->first();

        if ($cart) {
            $cart->quantity += 1; // Kalau ada, tambah jumlahnya
            $cart->save();
        } else {
            Cart::create([ // Kalau belum, buat baru
                'product_id' => $id,
                'session_id' => $sessionId,
                'quantity' => 1
            ]);
        }

        return redirect()->route('cart.index'); // Lempar ke halaman keranjang
    }

    // --- LIHAT KERANJANG ---
    public function viewCart()
    {
        $sessionId = Session::getId();
        $cartItems = Cart::where('session_id', $sessionId)->with('product')->get();
        
        $total = 0;
        foreach($cartItems as $item) {
            $total += $item->product->price * $item->quantity;
        }

        return view('marketplace.cart', compact('cartItems', 'total'));
    }

    // --- HAPUS ITEM ---
    public function deleteCartItem($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->delete();
        return redirect()->back();
    }
}
