<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CartController extends Controller
{
    function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $totalAmount = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $item['product'] = $product;
                $item['total_price'] = $item['price'] * $item['quantity'];
                $totalAmount += $item['total_price'];
                $cartItems[] = (object) $item; // تحويل إلى object
            }
        }

        return view('frontend.cart', compact('cartItems', 'totalAmount'));
    }

    public function remove(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required'
            ]);

            $itemId = $request->item_id; // هذا هو index المصفوفة وليس product_id

            // عرض محتوى السلة للتصحيح
            \Log::info('محاولة حذف المنتج في index: ' . $itemId);
            \Log::info('السلة الحالية:', session()->get('cart', []));

            $cart = session()->get('cart', []);

            // التحقق إذا كان index موجود في المصفوفة
            if (isset($cart[$itemId])) {
                // إزالة العنصر باستخدام index
                unset($cart[$itemId]);

                // إعادة ترتيب المفاتيح (اختياري)
                $cart = array_values($cart);

                session()->put('cart', $cart);

                return response()->json([
                    'success' => true,
                    'message' => 'تم إزالة المنتج من السلة بنجاح'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود في السلة. المفاتيح الموجودة: ' . implode(', ', array_keys($cart))
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }
    public function update(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required',
                'quantity' => 'required|integer|min:1'
            ]);

            $productId = $request->item_id;
            $quantity = $request->quantity;

            $cart = session()->get('cart', []);

            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] = $quantity;
                session()->put('cart', $cart);

                return response()->json([
                    'success' => true,
                    'message' => 'تم تحديث الكمية بنجاح'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود في السلة'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function clear(Request $request)
    {
        try {
            session()->forget('cart');

            return response()->json([
                'success' => true,
                'message' => 'تم إفراغ السلة بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function add(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
                'unit_type' => 'sometimes|in:retail,wholesale'
            ]);

            $productId = $request->product_id;
            $quantity = $request->quantity;
            $unitType = $request->unit_type ?? 'retail';

            // الحصول على السلة من الجلسة
            $cart = session()->get('cart', []);

            // البحث إذا كان المنتج موجود باستخدام product_id
            $found = false;
            foreach ($cart as $key => $item) {
                if ($item['id'] == $productId) {
                    // تحديث الكمية
                    $cart[$key]['quantity'] += $quantity;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                // إضافة منتج جديد
                $product = Product::find($productId);

                $newItem = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => ($unitType == 'wholesale') ? $product->price_b : $product->price_c,
                    'price_per_unit' => ($unitType == 'wholesale') ? $product->price_b : $product->price_c,
                    'quantity' => $quantity,
                    'unit_type' => $unitType,
                    'image' => $product->media->first()->filename ?? null,
                    'total_price' => (($unitType == 'wholesale') ? $product->price_b : $product->price_c) * $quantity
                ];

                $cart[] = $newItem; // إضافة كمصفوفة وليس باستخدام product_id كمفتاح
            }

            // حفظ في الجلسة
            session()->put('cart', $cart);

            // حساب عدد العناصر في السلة
            $cartCount = count($cart);

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة المنتج إلى السلة',
                'cart_count' => $cartCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function count()
    {
        $cart = session()->get('cart', []);
        $cartCount = count($cart);

        return response()->json([
            'count' => $cartCount
        ]);
    }
}
