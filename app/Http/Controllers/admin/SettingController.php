<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getSettings();
        return view('backend.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'news_ticker_content' => 'nullable|string',
            'news_ticker_active' => 'nullable|boolean',
            'usd_rate' => 'required|numeric|min:0',
            'show_prices_in_usd' => 'boolean',
            'show_prices_in_syp' => 'boolean',
            'profit_percentage' => 'nullable|numeric|min:0|max:100',
            'site_name' => 'required|string|max:255',
            'site_logo' => 'nullable|string|max:500',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'contact_address' => 'nullable|string|max:500',
            'social_facebook' => 'nullable|url|max:255',
            'social_twitter' => 'nullable|url|max:255',
            'social_instagram' => 'nullable|url|max:255',
            'social_whatsapp' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // dd($request->news_ticker_active);

        $settings = Setting::getSettings();

        // معالجة روابط السوشيال ميديا
        $socialLinks = [];
        if ($request->social_facebook) $socialLinks['facebook'] = $request->social_facebook;
        if ($request->social_twitter) $socialLinks['twitter'] = $request->social_twitter;
        if ($request->social_instagram) $socialLinks['instagram'] = $request->social_instagram;
        if ($request->social_whatsapp) $socialLinks['whatsapp'] = $request->social_whatsapp;

        // news_ticker_active

        $data = $request->except(['_token', '_method', 'social_facebook', 'social_twitter', 'social_instagram', 'social_whatsapp']);
        $data['social_links'] = json_encode($socialLinks);

        $settings->update($data);

        if (isset($request->news_ticker_active) && $request->news_ticker_active == 1) {
            $settings->update(['news_ticker_active' => true]);
       } else {
            $settings->update(['news_ticker_active' => false]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'تم تحديث الإعدادات بنجاح.');
    }

    public function updateCurrency(Request $request)
    {
        $request->validate([
            'usd_rate' => 'required|numeric|min:1',
            'profit_percentage' => 'required|numeric|min:0|max:100',
        ]);

        $settings = Setting::getSettings();

        $settings->update([
            'usd_rate' => $request->usd_rate,
            'profit_percentage' => $request->profit_percentage,
        ]);

        return redirect()->back()->with('success', 'تم تحديث إعدادات العملة بنجاح.');
    }

    public function updateDisplay(Request $request)
    {
        $request->validate([
            'show_prices_in_usd' => 'boolean',
            'show_prices_in_syp' => 'boolean',
            'news_ticker_active' => 'boolean',
            'news_ticker_content' => 'nullable|string',
        ]);

        $settings = Setting::getSettings();

        $settings->update([
            'show_prices_in_usd' => $request->has('show_prices_in_usd'),
            'show_prices_in_syp' => $request->has('show_prices_in_syp'),
            'news_ticker_active' => $request->has('news_ticker_active'),
            'news_ticker_content' => $request->news_ticker_content,
        ]);

        return redirect()->back()->with('success', 'تم تحديث إعدادات العرض بنجاح.');
    }
}
