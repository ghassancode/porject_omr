<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders (Admin).
     */
    public function index(Request $request)
    {
        $query = Order::with('user');
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('backend.orders.admin-index', compact('orders'));
    }

    /**
     * Display the specified order (Admin).
     */
    public function show(Order $order)
    {
        $order->load('items.product', 'user');
        
        return view('backend.orders.admin-show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $data = [];
        
        if ($request->has('status') && in_array($request->status, ['pending', 'confirmed', 'shipped', 'delivered', 'cancelled'])) {
            $data['status'] = strval($request->status);
        }
        if ($request->has('payment_status') && in_array($request->payment_status, ['pending', 'paid', 'failed'])) {
            $data['payment_status'] = strval($request->payment_status);
        }
        if ($request->has('payment_method') && in_array($request->payment_method, ['cash', 'bank_transfer', 'card'])) {
            $data['payment_method'] = strval($request->payment_method);
        }
        
        if (!empty($data)) {
            $order->update($data);
        }
        
        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }
}
