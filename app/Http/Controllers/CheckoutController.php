<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = $this->getCartItems();
        $total = $this->calculateTotal($cartItems);
        $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;

        return view('backend.wholesale-checkout', compact('cartItems', 'total', 'usdRate'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'shipping_address' => 'required|string',
            'shipping_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash',
            'currency' => 'required|in:syp,usd',
            'notes' => 'nullable|string'
        ]);

        $cartItems = $this->getCartItems();

        if ($cartItems->isEmpty()) {
            return back()->withErrors(['error' => 'السلة فارغة. أضف منتجات قبل إتمام الطلب.']);
        }

        DB::beginTransaction();

        try {
            $orderNumber = 'OMR-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $orderData = [
                'order_number' => $orderNumber,
                'user_id' => $user?->id,
                'guest_name' => $user?->name,
                'guest_phone' => $request->shipping_phone,
                'guest_email' => $user?->email,
                'shipping_address' => $request->shipping_address,
                'shipping_phone' => $request->shipping_phone,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'status' => 'pending',
                'notes' => $request->notes,
                'subtotal' => $this->calculateTotal($cartItems),
                'total' => $this->calculateTotal($cartItems),
            ];

            if (Schema::hasColumn('orders', 'payment_currency')) {
                $orderData['payment_currency'] = $request->currency;
            }

            $order = Order::create($orderData);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product->id,
                    'product_name' => $item->product->name,
                    'product_code' => $item->product->code,
                    'product_price' => $item->price ?? $item->price_per_unit,
                    'unit_type' => $item->unit_type ?? 'retail',
                    'quantity' => $item->quantity,
                    'price_per_unit' => $item->price ?? $item->price_per_unit,
                    'total_price' => ($item->price ?? $item->price_per_unit) * $item->quantity,
                    'options' => $item->options ?? [],
                ]);

                $item->product->decrement('stock_quantity', $item->quantity);
            }

            $this->clearCart();

            DB::commit();

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'تم تأكيد الطلب بنجاح وهو الآن قيد الانتظار. رقم الطلب: ' . $orderNumber);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout failed: ' . $e->getMessage() . ' - Trace: ' . $e->getTraceAsString());
            
            return back()->withErrors(['error' => 'حدث خطأ في معالجة الطلب: ' . $e->getMessage()]);
        }
    }

    private function getCartItems()
    {
        if (auth()->check()) {
            $cart = Cart::getActiveCart(auth()->user());
            if ($cart) {
                return $cart->items()->with('product.media')->get();
            }
        }

        $sessionCart = session()->get('cart', []);

        if (!empty($sessionCart)) {
            return collect($sessionCart)->map(function ($item) {
                $product = Product::with('media')->find($item['id']);
                if ($product) {
                    $item['product'] = $product;
                    return (object) $item;
                }
                return null;
            })->filter()->values();
        }

        return collect();
    }

    private function calculateTotal($cartItems)
    {
        return $cartItems->sum(fn($item) => ($item->price ?? $item->price_per_unit) * $item->quantity);
    }

    private function calculateTotalFromCart()
    {
        $cartItems = $this->getCartItems();
        return $this->calculateTotal($cartItems);
    }

    private function moveCartToOrder(Order $order)
    {
        $cartItems = $this->getCartItems();

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'product_name' => $item->product->name,
                'product_code' => $item->product->code,
                'product_price' => $item->price,
                'unit_type' => $item->unit_type ?? 'retail',
                'quantity' => $item->quantity,
                'price_per_unit' => $item->price,
                'total_price' => $item->price * $item->quantity,
                'options' => $item->options ?? [],
            ]);

            // تقليل المخزون
            $item->product->decrement('stock_quantity', $item->quantity);
        }
    }

    private function clearCart()
    {
        if (auth()->check()) {
            $cart = Cart::getActiveCart(auth()->user());
            $cart?->clear();
        }
        session()->forget('cart');
    }
}
