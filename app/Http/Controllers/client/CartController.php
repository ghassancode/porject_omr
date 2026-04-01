<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CartController extends Controller
{

    public function index()
    {
        $user = auth()->user();

        // الحصول على السلة النشطة للمستخدم المسجل
        $cart = null;
        $cartItems = [];
        $cartSession = session()->get('cart', []);

        if ($user) {
            $cart = Cart::getActiveCart($user);
            if ($cart) {
                $cartItems = $cart->items()->with(['product' => function ($query) {
                    $query->with('media');
                }])->get();
                
                // مزامنة سلة الجلسة مع قاعدة البيانات إذا كانت فارغة
                if (empty($cartSession) && $cartItems->isNotEmpty()) {
                    foreach ($cartItems as $item) {
                        $cartSession[$item->product_id] = [
                            'id' => $item->product->id,
                            'name' => $item->product->name,
                            'price' => $item->price_per_unit,
                            'quantity' => $item->quantity,
                            'unit_type' => $item->unit_type,
                            'image' => $item->product->media->first()->filename ?? null
                        ];
                        
                    }
                    session()->put('cart', $cartSession);
                }
            }
        } else {
            // للمستخدمين غير المسجلين، استخدام سلة الجلسة فقط
            $cartItems = collect($cartSession)->map(function ($item) {
                return (object) $item;
            });
        }

        // حساب المجموع الكلي
        $totalAmount = 0;
        foreach ($cartItems as $item) {
            $price = $item->price ?? $item->price_per_unit ?? 0;
            $totalAmount += $price * $item->quantity;
        }

        // dd($cartItems->first()->product->media->first()->filename);

        return view('backend.cart.index', compact('cart', 'cartItems', 'totalAmount'));
    }

    public function count()
    {
        return response()->json([
            'count' => $this->getCartCount()
        ]);
    }

    public function add(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
                'unit_type' => 'nullable|in:retail,wholesale' // إضافة لاختيار نوع الوحدة
            ]);

            $productId = $request->product_id;
            $quantity = $request->quantity;
            $unitType = $request->unit_type ?? 'wholesale';

            $product = Product::with('media')->findOrFail($productId);

            $sessionCart = session()->get('cart', []);

            if (auth()->check()) {
                // للمستخدمين المسجلين: استخدام نموذج Cart
                $user = auth()->user();

                // الحصول على السلة النشطة أو إنشاء واحدة جديدة
                $cart = Cart::getActiveCart($user) ?? Cart::createNewCart($user);

                // التحقق إذا كان المنتج موجوداً بالفعل في السلة
                $existingItem = $cart->items()->where('product_id', $productId)->first();
                $finalQuantity = $quantity;

                if ($existingItem) {
                    // تحديث الكمية للعنصر الموجود
                    $existingItem->incrementQuantity($quantity);
                    $finalQuantity = $existingItem->fresh()->quantity;
                } else {
                    // إضافة عنصر جديد للسلة
                    $pricePerUnit = $unitType === 'wholesale'
                        ? $product->price_b
                        : $product->price_c;

                    $cartItem = $cart->items()->create([
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'unit_type' => $unitType,
                        'price_per_unit' => $pricePerUnit,
                        'total_price' => $quantity * $pricePerUnit,
                        'options' => $request->options ?? [] // خيارات إضافية
                    ]);

                    $finalQuantity = $quantity;
                }

                // تحديث سلة الجلسة للمزامنة
                $sessionCart[$productId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $unitType === 'wholesale' ? $product->price_b : $product->price_c,
                    'quantity' => $finalQuantity,
                    'unit_type' => $unitType,
                    'image' => $product->media->first()->filename ?? null
                ];
            } else {
                // لغير المسجلين: استخدام الجلسة فقط
                if (isset($sessionCart[$productId])) {
                    $sessionCart[$productId]['quantity'] += $quantity;
                } else {
                    $sessionCart[$productId] = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $unitType === 'wholesale' ? $product->price_b : $product->price_c,
                        'quantity' => $quantity,
                        'unit_type' => $unitType,
                        'image' => $product->media->first()->filename ?? null
                    ];
                }
            }

            // حفظ في الجلسة
            session()->put('cart', $sessionCart);

            // حساب عدد المنتجات المختلفة في السلة
            $cartCount = $this->getCartCount();

            // حساب المجموع الكلي
            $totalAmount = 0;
            foreach ($sessionCart as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            return response()->json([
                'success' => true,
                'message' => 'تم إضافة المنتج إلى السلة',
                'cart_count' => $cartCount,
                'cart_total' => $totalAmount,
                'cart' => auth()->check() ? $cart->load('items.product.media') : $sessionCart
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صالحة',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('خطأ في إضافة المنتج للسلة: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إضافة المنتج للسلة'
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

            $user = auth()->user();
            $quantity = $request->quantity;

            if ($user) {
                $cart = Cart::getActiveCart($user);
                if ($cart) {
                    $cartItem = $cart->items()->find($request->item_id);
                    if ($cartItem) {
                        $cartItem->quantity = $quantity;
                        $cartItem->updateTotalPrice();
                    }
                }
            }

            // تحديث سلة الجلسة
            $cartSession = session()->get('cart', []);
            if (isset($cartSession[$request->item_id])) {
                $cartSession[$request->item_id]['quantity'] = $quantity;
                session()->put('cart', $cartSession);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث الكمية بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remove(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required'
            ]);

            $user = auth()->user();

            if ($user) {
                $cart = Cart::getActiveCart($user);
                if ($cart) {
                    $cart->items()->where('id', $request->item_id)->delete();
                }
            }

            // إزالة من سلة الجلسة
            $cartSession = session()->get('cart', []);
            unset($cartSession[$request->item_id]);
            session()->put('cart', $cartSession);

            // حساب عدد السلة المحدث
            $cartCount = $this->getCartCount();

            return response()->json([
                'success' => true,
                'message' => 'تم إزالة المنتج من السلة',
                'cart_count' => $cartCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getCartCount()
    {
        $user = auth()->user();
        $cartSession = session()->get('cart', []);

        if (!empty($cartSession)) {
            return count($cartSession);
        }

        if ($user) {
            $cart = Cart::getActiveCart($user);
            if ($cart) {
                return $cart->items()->count();
            }
        }

        return count($cartSession);
    }

}
