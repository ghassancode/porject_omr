<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
// use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\UploadedFile;
// use Intervention\Image\Facades\Image;
// use Intervention\Image\Facades\Image;

class Product extends Model
{

    protected $fillable = [
        'name',
        'description',
        'code',
        'height',
        'width',
        'price_c',//السعر للزبون
        'price_b',//السعر للتاجر
        'price_offer_c',//سعر العرض للزبون
        'price_offer_b',// سعر العرض للتاجر
        'package_unit',
        'package_quantity',
        'comments_enabled',
        'is_active',
        'is_show',
        'image',
        'section_id',
        'display_priority',

        'stock_quantity',
        'min_stock_alert',
        'is_available',
    ];

    protected $casts = [
        'height' => 'decimal:2',
        'width' => 'decimal:2',
        'price_c' => 'decimal:2',
        'price_b' => 'decimal:2',
        'price_offer_c' => 'decimal:2',
        'price_offer_b' => 'decimal:2',
        'comments_enabled' => 'boolean',
        'is_active' => 'boolean',
        'is_show' => 'boolean',
        'display_priority' => 'integer',

        'stock_quantity' => 'integer',
        'min_stock_alert' => 'integer',
        'package_quantity' => 'integer',
        'is_available' => 'boolean'
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function comments()
    {
        return $this->hasMany(ProductComments::class);
    }

    public function activeComments()
    {
        return $this->comments()->where('is_active', true);
    }
    public function activeProducts()
    {
        return $this->where('is_active', true);
    }
    public function activeProductsShow()
    {
        return $this->where('is_show', true);
    }

    public function media()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->is_show && $this->is_available && $this->stock_quantity > 0;
    }

    // التحقق من المخزون الكافي
    public function hasEnoughStock(int $quantity, string $unitType = 'retail'): bool
    {
        if ($unitType === 'wholesale') {
            $required = $quantity * $this->package_quantity;
            return $this->stock_quantity >= $required;
        }
        
        return $this->stock_quantity >= $quantity;
    }

    // الحصول على السعر بناءً على نوع الوحدة
    public function getPrice(string $unitType): float
    {
        if ($unitType === 'wholesale') {
            return $this->price_b; // سعر الجملة
        }
        
        return $this->price_c; // سعر المفرق
    }

    // العلاقة مع عناصر السلة
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    // العلاقة مع عناصر الطلب
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function favoriteUsers()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}