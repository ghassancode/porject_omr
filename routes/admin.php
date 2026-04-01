<?php

use App\Http\Controllers\admin\ProductCommentsController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\SectionController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// للمسؤولين فقط
Route::middleware(['admin'])->prefix('dashboard')->group(function () {
    // Sctions Routes
    Route::get("/sections", [SectionController::class, "index"])->middleware(['auth', 'admin'])->name("sections.index");
    Route::post("/sections/store", [SectionController::class, "store"])->middleware(['auth', 'admin'])->name("sections.store");
    Route::get("/sections/{section}/edit", [SectionController::class, "edit"])->middleware(['auth', 'admin'])->name("sections.edit");
    Route::post("/sections/{section}/update", [SectionController::class, "update"])->middleware(['auth', 'admin'])->name("sections.update");
    Route::post("/sections/{section}/update-photo", [SectionController::class, "updatePhoto"])->middleware(['auth', 'admin'])->name("sections.update.photo");
    Route::post('/sections/{section}/remove-photo', [SectionController::class, 'removePhoto'])->middleware(['auth', 'admin'])->name("sections.remove.photo");
    Route::post('/sections/{section}/destroy', [SectionController::class, 'destroy'])->middleware(['auth', 'admin'])->name("sections.destroy");

    Route::get('setting', [UserController::class, 'setting'])->name('admin.setting');

    // Product Routes
    Route::resource('/products', ProductController::class)->middleware('auth');
    Route::post('/products/{photo}/remove-photo', [ProductController::class, 'removePhoto'])->middleware(['auth', 'admin'])->name("product.remove.photo");

    Route::get('', function () {
        return view('backend.index');
    })->middleware(['auth', 'admin'])->name('dashboard');

    // Comments Routes
    Route::get('products/{product}/comments', [ProductCommentsController::class, 'index'])->name('product-comments.index');
    Route::get('products/{product}/comments/create', [ProductCommentsController::class, 'create'])->name('product-comments.create');
    Route::post('products/{product}/comments', [ProductCommentsController::class, 'store'])->name('product-comments.store');
    Route::get('comments/{comment}/edit', [ProductCommentsController::class, 'edit'])->name('product-comments.edit');
    Route::put('comments/{comment}', [ProductCommentsController::class, 'update'])->name('product-comments.update');
    Route::delete('comments/{comment}', [ProductCommentsController::class, 'destroy'])->name('product-comments.destroy');
    Route::post('comments/{comment}/toggle-status', [ProductCommentsController::class, 'toggleStatus'])->name('product-comments.toggle-status');

    Route::get('comments', [ProductCommentsController::class, 'adminIndex'])->name('admin.comments.index');
});

Route::middleware(['auth', 'verified', 'role:admin,editor'])->prefix('dashboard')->name('admin.')->group(function () {

    // مسارات المستخدمين
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/admin/users/{user}/toggle-active', [UserController::class, 'toggleActive'])
        ->name('users.toggle-active');



    // مسار لعرض المستخدم
    Route::get('users/{user}', [UserController::class, 'show'])
        ->name('users.show')
        ->where('user', '[0-9]+');

    // مسارات إضافية للمستخدمين
    Route::prefix('users/{user}')->group(function () {
        // تغيير كلمة المرور
        Route::get('change-password', [UserController::class, 'editPassword'])->name('users.edit-password');
        Route::put('change-password', [UserController::class, 'updatePassword'])->name('users.update-password');

        // تفعيل/تعطيل المستخدم
        Route::post('toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
    });

    // مسارات الطلبات
    Route::get('orders', [\App\Http\Controllers\admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [\App\Http\Controllers\admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/status', [\App\Http\Controllers\admin\OrderController::class, 'updateStatus'])->name('orders.update-status');

    // تصدير المستخدمين
    Route::get('users-export', [UserController::class, 'export'])->name('users.export');
});

// إعدادات الموقع
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    Route::put('/settings/currency', [SettingController::class, 'updateCurrency'])->name('admin.settings.currency');
    Route::put('/settings/display', [SettingController::class, 'updateDisplay'])->name('admin.settings.display');
});