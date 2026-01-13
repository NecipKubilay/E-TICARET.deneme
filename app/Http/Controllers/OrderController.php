<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Kullanıcının siparişleri
     */
    public function index(): View
    {
        $orders = Order::with(['address', 'orderItems.product'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    /**
     * Sipariş detay
     */
    public function show(Order $order): View
    {
        // Kullanıcının kendi siparişi mi kontrol et
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['address', 'orderItems.product']);

        return view('orders.show', compact('order'));
    }

    /**
     * Sipariş oluşturma formu
     */
    public function create(): View|RedirectResponse
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz boş!');
        }

        $addresses = Address::where('user_id', auth()->id())->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('orders.create', compact('cartItems', 'addresses', 'total'));
    }

    /**
     * Sipariş kaydetme
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
        ]);

        // Adresin kullanıcıya ait olduğunu kontrol et
        $address = Address::where('id', $request->address_id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Sepetiniz boş!');
        }

        // Stok kontrolü
        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', "{$item->product->name} için yeterli stok yok!");
            }
        }

        DB::beginTransaction();

        try {
            // Toplam fiyatı hesapla
            $totalPrice = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            // Sipariş oluştur
            $order = Order::create([
                'user_id' => auth()->id(),
                'address_id' => $request->address_id,
                'total_price' => $totalPrice,
                'status' => 'preparing',
            ]);

            // Sipariş detaylarını oluştur ve stokları güncelle
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                // Stok azalt
                $item->product->decrement('stock', $item->quantity);
            }

            // Sepeti temizle
            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            // Ödeme sayfasına yönlendir
            return redirect()->route('payment.checkout', $order)
                ->with('success', 'Siparişiniz oluşturuldu. Lütfen ödeme yapın.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Sipariş oluşturulurken bir hata oluştu!');
        }
    }
}
