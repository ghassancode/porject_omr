<?php
// app/Helpers/SettingsHelper.php

namespace App\Helpers;

use App\Models\Setting;

class SettingsHelper
{
    public static function get($key = null)
    {
        $settings = Setting::getSettings();
        
        if ($key) {
            return $settings->$key ?? null;
        }
        
        return $settings;
    }

    public static function usdRate()
    {
        return self::get('usd_rate');
    }

    public static function convertPrice($price, $from = 'usd', $to = 'syp')
    {
        $settings = self::get();
        
        if ($from === 'usd' && $to === 'syp') {
            return $price * $settings->usd_rate;
        } elseif ($from === 'syp' && $to === 'usd') {
            return $price / $settings->usd_rate;
        }
        
        return $price;
    }

    public static function showPricesIn($currency)
    {
        $settings = self::get();
        
        if ($currency === 'usd') {
            return $settings->show_prices_in_usd;
        } elseif ($currency === 'syp') {
            return $settings->show_prices_in_syp;
        }
        
        return false;
    }
}