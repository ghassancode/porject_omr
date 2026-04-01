<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductComments extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'comment',
        'rating',
        'is_active',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_active' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
     public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * نطاق للحصول على التعليقات النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * نطاق للحصول على التعليقات غير النشطة
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * نطاق للتعليقات ذات التقييم المحدد
     */
    public function scopeRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }
}
