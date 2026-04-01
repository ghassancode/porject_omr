<?php

// app/Models/CartItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'unit_type',
        'price_per_unit',
        'total_price',
        'options'
    ];

    protected $casts = [
        'options' => 'array',
        'price_per_unit' => 'decimal:2',
        'total_price' => 'decimal:2',
        'quantity' => 'integer'
    ];

    // العلاقة مع السلة
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    // العلاقة مع المنتج
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // تحديث السعر الإجمالي
    public function updateTotalPrice(): void
    {
        $this->total_price = $this->quantity * $this->price_per_unit;
        $this->save();
    }

    // زيادة الكمية
    public function incrementQuantity(int $amount = 1): void
    {
        $this->quantity += $amount;
        $this->updateTotalPrice();
    }

    // تقليل الكمية
    public function decrementQuantity(int $amount = 1): void
    {
        if ($this->quantity > $amount) {
            $this->quantity -= $amount;
            $this->updateTotalPrice();
        }
    }

    // التحقق من المخزون المتاح
    public function hasEnoughStock(): bool
    {
        if ($this->unit_type === 'wholesale') {
            $required = $this->quantity * $this->product->package_quantity;
            return $this->product->stock_quantity >= $required;
        }
        
        return $this->product->stock_quantity >= $this->quantity;
    }
}