<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * عرض قائمة طلبات العميل.
     */
    public function index()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('backend.orders.index', compact('orders'));
    }

    /**
     * عرض تفاصيل الطلب للمستخدم.
     */
    public function show(Order $order)
    {
        $user = Auth::user();
        if (!$user || $order->user_id !== $user->id) {
            abort(403);
        }

        $order->load('items.product');

        return view('backend.orders.show', compact('order'));
    }
}
