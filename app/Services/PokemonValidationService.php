<?php

namespace App\Services;

use App\Integrations\PokeApi\Contracts\PokeApiClientInterface;
use App\Repositories\Contracts\CustomPokemonRepositoryInterface;
use App\Services\Contracts\PokemonValidationServiceInterface;
use Illuminate\Support\Facades\Cache;

class PokemonValidationService implements PokemonValidationServiceInterface
{
    private const CACHE_PREFIX = 'pokemon_validation';
    private const CACHE_TTL = 3600; // 1 hour

    public function __construct(
        private readonly CustomPokemonRepositoryInterface $customPokemonRepository,
        private readonly PokeApiClientInterface $pokeApiClient
    ) {
    }

    /**
     * Check if Pokemon name already exists (in custom Pokemon or PokeAPI).
     *
     * @param string $name
     * @return bool
     */
    public function nameExists(string $name): bool
    {
        $normalizedName = strtolower($name);
        $cacheKey = self::CACHE_PREFIX . ':' . $normalizedName;

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($normalizedName) {
            // Check custom Pokemon first (faster)
            if ($this->customPokemonRepository->existsByName($normalizedName)) {
                return true;
            }

            // Check PokeAPI
            return $this->pokeApiClient->pokemonExists($normalizedName);
        });
    }

    public function existsInPokeApi(string $name): bool
    {
        $normalizedName = strtolower($name);
        $cacheKey = self::CACHE_PREFIX . ':pokeapi:' . $normalizedName;

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($normalizedName) {
            return $this->pokeApiClient->pokemonExists($normalizedName);
        });
    }

    /**
     * Get custom Pokemon name by ID.
     *
     * @param int $id
     * @return string|null
     */
    public function getCustomPokemonNameById(int $id): ?string
    {
        $customPokemon = $this->customPokemonRepository->findById($id);
        
        return $customPokemon?->name;
    }
}

