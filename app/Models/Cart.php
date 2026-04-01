<?php

// app/Models/Cart.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status'
    ];

    protected $casts = [
        'status' => 'string'
    ];

    // العلاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // العلاقة مع عناصر السلة
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    // الحصول على السلة النشطة للمستخدم
    public static function getActiveCart(User $user)
    {
        return $user->carts()
            ->where('status', 'active')
            ->first();
    }

    // إنشاء سلة جديدة للمستخدم
    public static function createNewCart(User $user)
    {
        return $user->carts()->create([
            'status' => 'active'
        ]);
    }

    // حساب مجموع السلة
    public function calculateTotal()
    {
        return $this->items->sum('total_price');
    }

    // التحقق إذا كانت السلة فارغة
    public function isEmpty()
    {
        return $this->items()->count() === 0;
    }

    // إفراغ السلة
    public function clear()
    {
        $this->items()->delete();
    }
}