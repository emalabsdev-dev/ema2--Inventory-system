<?php

declare(strict_types=1);

namespace App\Services\Performance;

use Closure;
use Illuminate\Support\Facades\Cache;

class CacheService
{
    private const PREFIX = 'inventorypro';

    /**
     * @template TReturn
     *
     * @param  array<string, mixed>  $parts
     * @param  Closure(): TReturn  $callback
     * @return TReturn
     */
    public function remember(string $domain, array $parts, int $seconds, Closure $callback): mixed
    {
        return Cache::remember($this->key($domain, $parts), $seconds, $callback);
    }

    /** @param  array<int, string>  $domains */
    public function invalidateMany(array $domains): void
    {
        foreach ($domains as $domain) {
            $this->invalidate($domain);
        }
    }

    public function invalidate(string $domain): void
    {
        $versionKey = $this->versionKey($domain);
        $version = Cache::get($versionKey, 1);
        $nextVersion = is_numeric($version) ? ((int) $version) + 1 : 2;

        Cache::forever($versionKey, $nextVersion);
    }

    /** @param  array<string, mixed>  $parts */
    private function key(string $domain, array $parts): string
    {
        $normalized = $this->normalize($parts);
        $version = Cache::get($this->versionKey($domain), 1);

        return self::PREFIX.':'.$domain.':v'.(is_numeric($version) ? (int) $version : 1).':'.hash('xxh128', json_encode($normalized, JSON_THROW_ON_ERROR));
    }

    private function versionKey(string $domain): string
    {
        return self::PREFIX.':'.$domain.':version';
    }

    /**
     * @param  array<string, mixed>  $parts
     * @return array<string, mixed>
     */
    private function normalize(array $parts): array
    {
        ksort($parts);

        foreach ($parts as $key => $value) {
            if (is_array($value)) {
                /** @var array<string, mixed> $value */
                $parts[$key] = $this->normalize($value);
            }
        }

        return $parts;
    }
}
