<?php

namespace App\Repositories;

use App\Models\CustomPokemon;
use App\Repositories\Contracts\CustomPokemonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class CustomPokemonRepository implements CustomPokemonRepositoryInterface
{
    private const CACHE_KEY_ALL_NAMES = 'custom_pokemons:all_names';
    private const CACHE_TTL = 3600; // 1 hour

    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return CustomPokemon::query()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function findById(int $id): ?CustomPokemon
    {
        return CustomPokemon::find($id);
    }

    public function findByName(string $name): ?CustomPokemon
    {
        return CustomPokemon::where('name', $name)->first();
    }

    public function existsByName(string $name): bool
    {
        return CustomPokemon::where('name', $name)->exists();
    }

    public function create(array $data): CustomPokemon
    {
        $customPokemon = CustomPokemon::create($data);
        
        // Invalidate cache
        Cache::forget(self::CACHE_KEY_ALL_NAMES);
        
        return $customPokemon;
    }

    public function update(int $id, array $data): CustomPokemon
    {
        $customPokemon = $this->findById($id);
        
        if (!$customPokemon) {
            throw new \RuntimeException("Custom Pokemon with ID {$id} not found.");
        }
        
        $customPokemon->update($data);
        
        // Invalidate cache
        Cache::forget(self::CACHE_KEY_ALL_NAMES);
        
        return $customPokemon->fresh();
    }

    public function delete(int $id): bool
    {
        $deleted = CustomPokemon::destroy($id) > 0;
        
        // Invalidate cache
        if ($deleted) {
            Cache::forget(self::CACHE_KEY_ALL_NAMES);
        }
        
        return $deleted;
    }

    public function getAllNames(): array
    {
        return Cache::remember(
            self::CACHE_KEY_ALL_NAMES,
            self::CACHE_TTL,
            fn() => CustomPokemon::pluck('name')->toArray()
        );
    }
}

