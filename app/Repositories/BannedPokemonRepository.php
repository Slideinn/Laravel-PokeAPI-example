<?php

namespace App\Repositories;

use App\Models\BannedPokemon;
use App\Repositories\Contracts\BannedPokemonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class BannedPokemonRepository implements BannedPokemonRepositoryInterface
{
    private const CACHE_TTL = 86400;

    private const CACHE_KEY_ALL_NAMES = 'banned_pokemons:all_names';

    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return BannedPokemon::query()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getAllNames(): Collection
    {
        return Cache::remember(
            self::CACHE_KEY_ALL_NAMES,
            self::CACHE_TTL,
            fn() => BannedPokemon::pluck('name')
        );
    }

    public function isBanned(string $name): bool
    {
        $normalizedName = strtolower($name);
        
        return $this->getAllNames()
            ->contains(fn($bannedName) => strtolower($bannedName) === $normalizedName);
    }

    public function findByName(string $name): ?BannedPokemon
    {
        return BannedPokemon::where('name', $name)->first();
    }

    public function create(array $data): BannedPokemon
    {
        $bannedPokemon = BannedPokemon::create($data);
        
        // Invalidate cache
        Cache::forget(self::CACHE_KEY_ALL_NAMES);
        
        return $bannedPokemon;
    }

    public function deleteByName(string $name): bool
    {
        $deleted = BannedPokemon::where('name', $name)->delete() > 0;
        
        // Invalidate cache
        if ($deleted) {
            Cache::forget(self::CACHE_KEY_ALL_NAMES);
        }
        
        return $deleted;
    }

    public function filterBanned(array $names): array
    {
        $bannedNames = $this->getAllNames()
            ->map(fn($name) => strtolower($name))
            ->toArray();
        
        return array_filter(
            $names,
            fn($name) => !in_array(strtolower($name), $bannedNames, true)
        );
    }
}

