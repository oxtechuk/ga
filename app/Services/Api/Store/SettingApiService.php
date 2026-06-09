<?php

declare(strict_types=1);

namespace App\Services\Api\Store;

use App\Services\Cache\BaseCacheService;

final class SettingApiService
{
    public function __construct(
        private readonly BaseCacheService $cache,
    ) {}

    public function list(?array $keys = null): array
    {
        $settings = $this->cache->rememberSettings();

        if ($keys) {
            $keys = array_map(fn ($key) => trim((string) $key), $keys);
            $result = [];

            foreach ($keys as $key) {
                if ($settings->has($key)) {
                    $result[$key] = $settings->get($key);
                }
            }

            return $result;
        }

        return $settings->toArray();
    }
}
