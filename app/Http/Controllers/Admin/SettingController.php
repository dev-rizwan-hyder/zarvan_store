<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = StoreSetting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'currency_symbol' => 'required|string|max:10',
            'shipping_fee' => 'required|numeric|min:0',
            'free_shipping_over' => 'nullable|numeric|min:0',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'hero_eyebrow' => 'nullable|string|max:80',
            'hero_title' => 'nullable|string|max:160',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_cta' => 'nullable|string|max:60',
            'marquee_text' => 'nullable|string|max:255',
            'promo_eyebrow' => 'nullable|string|max:80',
            'promo_title' => 'nullable|string|max:160',
            'promo_subtitle' => 'nullable|string|max:255',
            'promo_code' => 'nullable|string|max:40',
            'hero_image' => 'nullable|image|max:4096',
            'promo_image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('hero_image')) {
            $path = $request->file('hero_image')->store('storefront', 'public');
            StoreSetting::updateOrCreate(['key' => 'hero_image'], ['value' => $path]);
        }
        if ($request->hasFile('promo_image')) {
            $path = $request->file('promo_image')->store('storefront', 'public');
            StoreSetting::updateOrCreate(['key' => 'promo_image'], ['value' => $path]);
        }

        unset($validated['hero_image'], $validated['promo_image']);

        foreach ($validated as $key => $value) {
            StoreSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }

        return back()->with('success', 'Store settings updated.');
    }
}
