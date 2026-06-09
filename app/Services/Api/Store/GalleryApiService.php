<?php

declare(strict_types=1);

namespace App\Services\Api\Store;

use App\Services\Cache\BaseCacheService;

final class GalleryApiService
{
    public function __construct(
        private readonly BaseCacheService $cache,
    ) {}

    public function gallery(): array
    {
        $gallery = $this->cache->rememberSetting('main_gallery');

        return is_array($gallery) ? $gallery : [];
    }
}
