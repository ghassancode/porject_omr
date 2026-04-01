<?php

use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\CartController as CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\client\CartController as CartClientController;
use App\Http\Controllers\ProfileController;
use App\Models\Section;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // $sections = Section::all();
    // dd($sections->find(1)->children()->get());
    return view('frontend.index');
})->name('home');
Route::get('/categories', function () {
    return view('frontend.categories');
})->name('categories');
Route::get('/products', function () {
    return view('frontend.products');
})->name('products');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// Route::get('/test', function () {
//     return ('ghssdan');
// })->middleware('verified')->name('home');
Route::get('dashboard/products/home', [ProductController::class, 'home'])->middleware('auth')->name("product.home");
// Route::get('dashboard/products/show', [ProductController::class, 'show'])->middleware('auth')->name("product.show");

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard/cart', [CartClientController::class, 'index'])->name('client.cart.index');
    Route::post('/dashboard/cart/add', [CartClientController::class, 'add'])->name('client.cart.add');
    Route::post('/dashboard/cart/update', [CartClientController::class, 'update'])->name('client.cart.update'); 
    Route::post('/dashboard/cart/remove', [CartClientController::class, 'remove'])->name('client.cart.remove');

    // Favorites routes
    Route::post('/favorites/toggle/{product}', [\App\Http\Controllers\FavoritesController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/favorites/count', [\App\Http\Controllers\FavoritesController::class, 'count'])->name('favorites.count');
    Route::get('/dashboard/favorites', [\App\Http\Controllers\FavoritesController::class, 'index'])->name('client.favorites.index');

    // Wholesale checkout view
    Route::get('/dashboard/checkout', [\App\Http\Controllers\CheckoutController::class, 'index'])->name('client.checkout.index');
    Route::post('/dashboard/checkout', [\App\Http\Controllers\CheckoutController::class, 'store'])->name('client.checkout.store');

    // Orders
    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index'])
        ->name('client.orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\OrderController::class, 'show'])
        ->name('orders.show');
    Route::put('/orders/{order}/status', [\App\Http\Controllers\admin\OrderController::class, 'updateStatus'])
        ->name('admin.orders.update-status');
});



require __DIR__ . '/auth.php';
require __DIR__ . '/admin.php';
