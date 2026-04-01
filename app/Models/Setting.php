<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'news_ticker_content',
        'news_ticker_active',
        'usd_rate',
        'show_prices_in_usd',
        'show_prices_in_syp',
        'profit_percentage',
        'site_name',
        'site_logo',
        'contact_email',
        'contact_phone',
        'contact_address',
        'social_links',
    ];

    protected $casts = [
        'news_ticker_active' => 'boolean',
        'show_prices_in_usd' => 'boolean',
        'show_prices_in_syp' => 'boolean',
        'usd_rate' => 'decimal:2',
        'profit_percentage' => 'decimal:2',
        'social_links' => 'array',
    ];

    // دالة للحصول على الإعدادات
    public static function getSettings()
    {
        return self::firstOrCreate([], [
            'site_name' => 'متجر إلكتروني',
            'usd_rate' => 14000.00,
            'profit_percentage' => 10.00,
            'news_ticker_active' => true,
            'show_prices_in_usd' => true,
            'show_prices_in_syp' => true,
        ]);
    }

    // دالة لتحويل السعر من دولار إلى ليرة
    public function usdToSyp($price)
    {
        return $price * $this->usd_rate;
    }

    // دالة لتحويل السعر من ليرة إلى دولار
    public function sypToUsd($price)
    {
        return $price / $this->usd_rate;
    }

    // دالة لعرض السعر مع الربح
    public function applyProfit($price, $currency = 'usd')
    {
        $profit = $price * ($this->profit_percentage / 100);
        return $price + $profit;
    }

    // دالة لعرض سعر المنتج بعد الربح
    public function getProductPrice($basePrice, $currency = 'usd')
    {
        $priceWithProfit = $this->applyProfit($basePrice, $currency);
        
        if ($currency === 'usd') {
            return [
                'usd' => $priceWithProfit,
                'syp' => $this->usdToSyp($priceWithProfit)
            ];
        } else {
            return [
                'syp' => $priceWithProfit,
                'usd' => $this->sypToUsd($priceWithProfit)
            ];
        }
    }

    // التحقق من شريط الأخبار
    public function hasActiveNewsTicker()
    {
        return $this->news_ticker_active && !empty($this->news_ticker_content);
    }
}