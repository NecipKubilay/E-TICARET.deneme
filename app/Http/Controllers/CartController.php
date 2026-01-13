<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Sepet görüntüleme
     */
    public function index(): View
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Sepete ürün ekleme
     */
    public function add(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Stok kontrolü
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Yeterli stok yok!');
        }

        // Sepette zaten varsa miktarı güncelle
        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;

            if ($product->stock < $newQuantity) {
                return back()->with('error', 'Yeterli stok yok!');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Ürün sepete eklendi!');
    }

    /**
     * Sepet güncelleme
     */
    public function update(Request $request, Cart $cart): RedirectResponse
    {
        // Kullanıcının kendi sepet öğesi mi kontrol et
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Stok kontrolü
        if ($cart->product->stock < $request->quantity) {
            return back()->with('error', 'Yeterli stok yok!');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Sepet güncellendi!');
    }

    /**
     * Sepetten ürün çıkarma
     */
    public function remove(Cart $cart): RedirectResponse
    {
        // Kullanıcının kendi sepet öğesi mi kontrol et
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Ürün sepetten çıkarıldı!');
    }
}
