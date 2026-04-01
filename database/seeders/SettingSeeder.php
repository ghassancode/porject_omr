<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'متجر إلكتروني',
                'usd_rate' => 14000,
                'profit_percentage' => 10,
                'news_ticker_active' => true,
                'news_ticker_content' => 'مرحباً بكم في متجرنا الإلكتروني',
                'show_prices_in_usd' => true,
                'show_prices_in_syp' => true,
            ]
        );
    }
}
