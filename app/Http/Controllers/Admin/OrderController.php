<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Tüm siparişler
     */
    public function index(): View
    {
        $orders = Order::with(['user', 'address', 'orderItems'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Sipariş detay
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'address', 'orderItems.product']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Sipariş durumu güncelleme
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'status' => 'required|in:preparing,shipped,delivered',
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Sipariş durumu güncellendi!');
    }
}
