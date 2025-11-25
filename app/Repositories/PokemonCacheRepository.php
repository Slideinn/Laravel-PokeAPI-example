<?php

namespace App\Repositories;

use App\Repositories\Contracts\PokemonCacheRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class PokemonCacheRepository implements PokemonCacheRepositoryInterface
{
    private const CACHE_PREFIX = 'pokemon';
    private const CACHE_VERSION = 'v1';
    private const NOT_FOUND_MARKER = '__NOT_FOUND__';

    private function getCacheKey(string $name): string
    {
        $normalizedName = strtolower($name);
        return sprintf('%s:%s:%s', self::CACHE_PREFIX, $normalizedName, self::CACHE_VERSION);
    }

    public function get(string $name): ?array
    {
        $key = $this->getCacheKey($name);
        $data = Cache::tags([self::CACHE_PREFIX, "pokemon:{$name}"])->get($key);

        if ($data === self::NOT_FOUND_MARKER) {
            return null;
        }

        return $data;
    }

    public function put(string $name, array $data, ?int $ttl = null): void
    {
        $key = $this->getCacheKey($name);
        $ttl = $ttl ?? $this->calculateTtl();

        Cache::tags([self::CACHE_PREFIX, "pokemon:{$name}"])->put($key, $data, $ttl);
    }

    public function putNotFound(string $name, ?int $ttl = null): void
    {
        $key = $this->getCacheKey($name);
        $ttl = $ttl ?? config('pokeapi.cache.not_found_ttl', 3600);

        Cache::tags([self::CACHE_PREFIX, "pokemon:{$name}"])->put($key, self::NOT_FOUND_MARKER, $ttl);
    }

    public function isNotFound(string $name): bool
    {
        $key = $this->getCacheKey($name);
        $data = Cache::tags([self::CACHE_PREFIX, "pokemon:{$name}"])->get($key);

        return $data === self::NOT_FOUND_MARKER;
    }

    public function forget(string $name): void
    {
        $key = $this->getCacheKey($name);
        Cache::tags([self::CACHE_PREFIX, "pokemon:{$name}"])->forget($key);
    }

    public function clearAll(): void
    {
        Cache::tags([self::CACHE_PREFIX])->flush();
    }

    /**
     * Calculate TTL until next day 12:00 UTC+1.
     *
     * @return int
     */
    public function calculateTtl(): int
    {
        $now = Carbon::now('UTC');
        $targetTime = Carbon::now('Europe/Warsaw')->setTime(12, 0, 0);

        // If it's already past 12:00 today, target tomorrow
        if ($now->setTimezone('Europe/Warsaw')->hour >= 12) {
            $targetTime->addDay();
        }

        // Convert to UTC for calculation
        $targetTimeUtc = $targetTime->setTimezone('UTC');
        
        return max(0, $now->diffInSeconds($targetTimeUtc));
    }
}

