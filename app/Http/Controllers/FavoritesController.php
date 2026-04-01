<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritesController extends Controller
{
    public function toggle(Request $request, $productId)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'يرجى تسجيل الدخول أولاً'
            ], 401);
        }

        $product = Product::findOrFail($productId);
        $isFavorited = $user->favoriteProducts()->where('product_id', $product->id)->exists();

        if ($isFavorited) {
            // إزالة من المفضلة
            $user->favoriteProducts()->detach($productId);
            $message = 'تم إزالة المنتج من المفضلة';
        } else {
            // إضافة للمفضلة
            $user->favoriteProducts()->attach($productId);
            $message = 'تم إضافة المنتج للمفضلة';
        }

        $favoritesCount = $user->favorites()->count();

        return response()->json([
            'success' => true,
            'message' => $message,
            'is_favorited' => !$isFavorited,
            'favorites_count' => $favoritesCount
        ]);
    }

    public function count()
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['count' => 0]);
        }

        $count = $user->favorites()->count();

        return response()->json([
            'count' => $count
        ]);
    }

    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'يرجى تسجيل الدخول أولاً');
        }

        $favorites = $user->favorites()->with('product.media')->get();
        $usdRate = \App\Models\Setting::getSettings()->usd_rate ?? 14000;

        return view('backend.favorites.index', compact('favorites', 'usdRate'));
    }
}
