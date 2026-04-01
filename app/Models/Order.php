<?php

// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'subtotal',
        'discount',
        'tax',
        'shipping_cost',
        'total',
        'shipping_address',
        'shipping_phone',
        'notes',
        'payment_method',
        'payment_currency',
        'payment_status',
        'paid_at'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime'
    ];

    // إنشاء رقم طلب فريد عند الإنشاء
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(Str::random(8)) . '-' . time();
        });
    }

    // العلاقة مع المستخدم
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // العلاقة مع عناصر الطلب
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // تحديث حالة الطلب
    public function updateStatus(string $status): void
    {
        $this->status = $status;
        $this->save();
        
        // إذا كان الطلب مكتملاً، تحديث المخزون
        if ($status === 'delivered') {
            $this->updateStock();
        }
    }

    // تحديث المخزون بعد اكتمال الطلب
    private function updateStock(): void
    {
        foreach ($this->items as $item) {
            $item->updateProductStock();
        }
    }

    // التحقق إذا كان الطلب قابلاً للإلغاء
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'processing']);
    }

    // علامة الوصول للطلبات (Scope)
    public function scopeForUser($query, User $user)
    {
        return $query->where('user_id', $user->id);
    }

    // التحقق من حالة الدفع
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }
}
