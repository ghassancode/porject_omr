<?php

// app/Models/OrderItem.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_code',
        'product_price',
        'unit_type',
        'quantity',
        'price_per_unit',
        'total_price',
        'options',
        'item_status'
    ];

    protected $casts = [
        'options' => 'array',
        'product_price' => 'decimal:2',
        'price_per_unit' => 'decimal:2',
        'total_price' => 'decimal:2',
        'quantity' => 'integer'
    ];

    // العلاقة مع الطلب
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // العلاقة مع المنتج
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // تحديث حالة العنصر
    public function updateItemStatus(string $status): void
    {
        $this->item_status = $status;
        $this->save();
    }

    // تحديث مخزون المنتج
    public function updateProductStock(): void
    {
        $product = $this->product;
        
        if ($this->unit_type === 'wholesale') {
            $quantityToDeduct = $this->quantity * $product->package_quantity;
        } else {
            $quantityToDeduct = $this->quantity;
        }
        
        $product->stock_quantity -= $quantityToDeduct;
        
        // تفعيل تنبيه المخزون إذا لزم الأمر
        if ($product->stock_quantity <= $product->min_stock_alert) {
            // يمكن إرسال إشعار هنا
        }
        
        $product->save();
    }

    // الحصول على السعر بناءً على نوع الوحدة
    public static function getPriceBasedOnUnit(Product $product, string $unitType): float
    {
        if ($unitType === 'wholesale') {
            return $product->price_b; // سعر الجملة
        }
        
        return $product->price_c; // سعر المفرق
    }
}