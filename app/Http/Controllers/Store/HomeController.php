<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Offer;
use App\Models\Brand;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index()
    {
        $featuredCars   = Car::with('brand')->where('is_featured', true)->where('is_active', true)->latest()->limit(8)->get();

        $activeOffers   = Offer::active()->with('cars.brand')->limit(4)->get();
        $brands         = Brand::where('is_active', true)->withCount('cars')->get();
        $latestPosts    = BlogPost::published()->latest('published_at')->limit(3)->get();
        $stats = [
            'cars'    => Car::where('is_active', true)->count(),
            'brands'  => Brand::where('is_active', true)->count(),
        ];

        // Fetch missing data for home page sections (Gallery, Partners, Testimonials)
        $testimonials = \App\Models\Testimonial::where('is_visible', true)->get();
        $partners = \App\Models\Partner::orderBy('sort_order')->get();
        
        $featuredDesign = \App\Models\ProjectDesign::where('is_featured', true)->first();
        $otherDesigns = \App\Models\ProjectDesign::where(function($query) use ($featuredDesign) {
            if ($featuredDesign) {
                $query->where('id', '!=', $featuredDesign->id);
            }
        })->orderBy('sort_order')->take(4)->get();

        $heroSetting = \App\Models\Setting::where('key', 'store_home_hero')->first();
        $hero = $heroSetting ? $heroSetting->value : [
            'title' => 'قيادة الأحلام <span class="highlight">تبدأ من هنا</span>',
            'subtitle' => 'اكتشف مجموعتنا الحصرية من السيارات الفاخرة بأفضل الأسعار وخطط التقسيط.',
            'image' => null
        ];

        $filterBrands = \App\Models\Brand::whereHas('cars')->orderBy('name')->get();
        $filterCategories = \App\Models\CarCategory::orderBy('name')->get();
        $filterYears = \App\Models\Car::where('is_active', true)->distinct()->pluck('year')->sortDesc();

        $bentoCars = Car::with('brand')->where('is_active', true)->latest()->take(5)->get();
        
        // Fetch Featured Offers (Posters) for the Section Cars
        $featuredOffers = \App\Models\ProjectDesign::where('type', 'featured_offer')
            ->orderBy('sort_order')
            ->take(3)
            ->get();
        
        // Fetch Social Media designs for the social section
        $socialDesigns = \App\Models\ProjectDesign::where('type', 'social')
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        // Fetch highlighted cars
        $highlightedCars = Car::with('brand')
            ->where('is_highlighted', '!=', 'none')
            ->where('is_active', true)
            ->latest()
            ->get();

        // Hero Video & Ads — kept for backward compat but hero slider is primary now
        $heroVideoSetting    = \App\Models\Setting::where('key', 'hero_video')->first();
        $heroVideo           = $heroVideoSetting ? $heroVideoSetting->value : null;

        $heroAd1ImageSetting = \App\Models\Setting::where('key', 'hero_ad_1_image')->first();
        $heroAd2ImageSetting = \App\Models\Setting::where('key', 'hero_ad_2_image')->first();
        $heroAd1LinkSetting  = \App\Models\Setting::where('key', 'hero_ad_1_link')->first();
        $heroAd2LinkSetting  = \App\Models\Setting::where('key', 'hero_ad_2_link')->first();

        $heroAd1 = [
            'image' => $heroAd1ImageSetting ? $heroAd1ImageSetting->value : null,
            'link'  => $heroAd1LinkSetting  ? $heroAd1LinkSetting->value  : null,
        ];
        $heroAd2 = [
            'image' => $heroAd2ImageSetting ? $heroAd2ImageSetting->value : null,
            'link'  => $heroAd2LinkSetting  ? $heroAd2LinkSetting->value  : null,
        ];

        // Hero Slides (Carousel Slider Banners)
        $heroSlidesSetting = \App\Models\Setting::where('key', 'hero_slides')->first();
        $heroSlides = [];
        if ($heroSlidesSetting && !empty($heroSlidesSetting->value)) {
            $heroSlides = is_array($heroSlidesSetting->value)
                ? $heroSlidesSetting->value
                : (json_decode($heroSlidesSetting->value, true) ?: []);
        }

        // Promo Popup
        $promoPopupSetting = \App\Models\Setting::where('key', 'promo_popup')->first();
        $promoPopup = $promoPopupSetting ? $promoPopupSetting->value : null;

        return view('store.home', compact(
            'featuredCars', 'activeOffers', 'brands', 'latestPosts', 'stats',
            'testimonials', 'partners', 'featuredDesign', 'socialDesigns', 'hero',
            'filterBrands', 'filterCategories', 'filterYears', 'bentoCars',
            'heroVideo', 'heroAd1', 'heroAd2', 'featuredOffers', 'highlightedCars',
            'heroSlides', 'promoPopup'
        ));
    }
}
