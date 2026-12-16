<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

class PublicCache
{
    private const VERSION_KEY_PREFIX = 'rmm:ver:';

    private static function domainFor(string $prefix): string
    {
        if ($prefix === 'home_page') {
            return 'home';
        }

        if (str_starts_with($prefix, 'case_stud')) {
            return 'case_studies';
        }

        if (str_ends_with($prefix, '_news')) {
            return 'posts_news';
        }

        if (str_ends_with($prefix, '_article')) {
            return 'posts_article';
        }

        if ($prefix === 'post_categories') {
            return 'taxonomy';
        }

        return 'global';
    }

    public static function version(string $domain = 'global'): int
    {
        try {
            return (int) Cache::get(self::VERSION_KEY_PREFIX . $domain, 1);
        } catch (\Throwable) {
            return 1;
        }
    }

    public static function key(string $prefix, array $params = []): string
    {
        $domain = self::domainFor($prefix);
        $hash = $params === [] ? 'default' : md5(json_encode($params));

        return sprintf('rmm:%s:v%d:%s:%s', $domain, self::version($domain), $prefix, $hash);
    }

    public static function remember(string $prefix, array $params, int $ttlSeconds, Closure $callback): mixed
    {
        try {
            return Cache::remember(self::key($prefix, $params), $ttlSeconds, $callback);
        } catch (\Throwable) {
            return $callback();
        }
    }

    public static function bumpDomains(array $domains): void
    {
        foreach (array_unique($domains) as $domain) {
            try {
                Cache::forever(self::VERSION_KEY_PREFIX . $domain, self::version($domain) + 1);
            } catch (\Throwable) {
                // Abaikan bila cache store tidak tersedia
            }
        }
    }

    public static function flushCaseStudies(): void
    {
        self::bumpDomains(['home', 'case_studies']);
    }

    public static function flushPosts(?string $type = null): void
    {
        $domains = ['home'];

        if ($type === 'news') {
            $domains[] = 'posts_news';
        } elseif ($type === 'article') {
            $domains[] = 'posts_article';
        } else {
            $domains[] = 'posts_news';
            $domains[] = 'posts_article';
        }

        self::bumpDomains($domains);
    }

    public static function flushTaxonomy(): void
    {
        self::bumpDomains(['home', 'taxonomy', 'posts_news', 'posts_article', 'case_studies']);
    }

    public static function flush(): void
    {
        self::bumpDomains(['global', 'home', 'taxonomy', 'posts_news', 'posts_article', 'case_studies']);
    }
}
