<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Offer;

class OfferController extends Controller
{
    public function index()
    {
        $heroSetting = \App\Models\Setting::where('key', 'store_offers_hero')->first();
        $hero = $heroSetting ? $heroSetting->value : [
            'title' => 'أفضل <span class="highlight">العروض</span>',
            'subtitle' => 'استفد من أقوى العروض التمويلية والنقدية المتاحة حالياً.',
            'image' => null
        ];

        $offers = Offer::active()->with(['cars.brand'])->latest()->paginate(12);

        // Fetch 5 cars for the bento gallery
        $bentoCars = \App\Models\Car::where('is_active', true)
            ->where(function($q) {
                $q->where('is_featured', true)->orWhereHas('offers');
            })
            ->with(['brand', 'offers'])
            ->latest()
            ->take(5)
            ->get();

        $settings = \App\Models\Setting::all()->pluck('value', 'key');
        $mainGallery = isset($settings['main_gallery']) ? (is_array($settings['main_gallery']) ? $settings['main_gallery'] : (json_decode($settings['main_gallery'], true) ?: [])) : [];

        return view('store.offers.index', compact('offers', 'hero', 'bentoCars', 'mainGallery'));
    }
}
