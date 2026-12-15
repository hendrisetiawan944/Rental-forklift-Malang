<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

class PublicCache
{
    private const VERSION_KEY = 'public_content_cache_version';

    public static function version(): int
    {
        try {
            return (int) Cache::get(self::VERSION_KEY, 1);
        } catch (\Throwable) {
            return 1;
        }
    }

    public static function key(string $prefix, array $params = []): string
    {
        $hash = $params === [] ? 'default' : md5(json_encode($params));

        return sprintf('rmm:v%d:%s:%s', self::version(), $prefix, $hash);
    }

    public static function remember(string $prefix, array $params, int $ttlSeconds, Closure $callback): mixed
    {
        try {
            return Cache::remember(self::key($prefix, $params), $ttlSeconds, $callback);
        } catch (\Throwable) {
            return $callback();
        }
    }

    public static function flush(): void
    {
        try {
            Cache::forever(self::VERSION_KEY, self::version() + 1);
        } catch (\Throwable) {
            // Abaikan bila cache store tidak tersedia
        }
    }
}
