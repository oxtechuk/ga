<?php

declare(strict_types=1);

namespace App\Services\Api\Store;

use App\Services\Cache\HomeCacheService;

final class HomeApiService
{
    public function __construct(
        private readonly HomeCacheService $cache,
    ) {}

    public function home(): array
    {
        $data = $this->cache->rememberHomeData();

        $heroSetting = $this->cache->rememberSetting('store_home_hero');
        $hero = $heroSetting ?: [
            'title' => __('store-api.home.hero.title'),
            'subtitle' => __('store-api.home.hero.subtitle'),
            'image' => null,
        ];

        return [
            'featured_cars' => ($data['featuredCars'] ?? collect())->values(),
            'active_offers' => ($data['activeOffers'] ?? collect())->values(),
            'brands' => ($data['brands'] ?? collect())->values(),
            'latest_posts' => ($data['latestPosts'] ?? collect())->values(),
            'stats' => $data['stats'] ?? [],
            'testimonials' => ($data['testimonials'] ?? collect())->values(),
            'partners' => ($data['partners'] ?? collect())->values(),
            'hero' => $hero,
            'featured_design' => $data['featuredDesign'],
            'social_designs' => ($data['socialDesigns'] ?? collect())->values(),
            'filter_brands' => ($data['filterBrands'] ?? collect())->values(),
            'filter_categories' => ($data['filterCategories'] ?? collect())->values(),
            'filter_years' => ($data['filterYears'] ?? collect())->values(),
            'bento_cars' => ($data['bentoCars'] ?? collect())->values(),
            'featured_offers' => ($data['featuredOffers'] ?? collect())->values(),
            'highlighted_cars' => ($data['highlightedCars'] ?? collect())->values(),
            'hero_slides' => $data['heroSlides'] ?? [],
        ];
    }
}
