<?php

namespace App\Repositories\Contracts;

interface PokemonCacheRepositoryInterface
{
    public function get(string $name): ?array;

    public function put(string $name, array $data, ?int $ttl = null): void;

    public function putNotFound(string $name, ?int $ttl = null): void;


    public function isNotFound(string $name): bool;

    public function forget(string $name): void;

    public function clearAll(): void;

    /**
     * Calculate TTL until next day 12:00 UTC+1.
     *
     * @return int
     */
    public function calculateTtl(): int;
}

