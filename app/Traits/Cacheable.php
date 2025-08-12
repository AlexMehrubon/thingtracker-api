<?php
declare(strict_types=1);


namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait Cacheable
{
    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        return Cache::tags(self::CACHE_TAG)->remember($key, $ttl, $callback);
    }

    public function flush(array $tags): void
    {
        Cache::tags($tags)->flush();
    }
}
