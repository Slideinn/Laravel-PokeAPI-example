<?php

namespace App\Services\Strategies;

use App\Integrations\PokeApi\Contracts\PokeApiClientInterface;
use App\Integrations\PokeApi\DTOs\PokeApiPokemonDTO;
use App\Integrations\PokeApi\Exceptions\PokemonNotFoundException;
use App\Repositories\Contracts\PokemonCacheRepositoryInterface;
use Illuminate\Support\Facades\Log;

class DataRetrievalStrategy
{
    public function __construct(
        private readonly PokemonCacheRepositoryInterface $cacheRepository,
        private readonly PokeApiClientInterface $pokeApiClient
    ) {
    }

    /**
     * Retrieve Pokemon data using cache-first strategy.
     *
     * @param string $name
     * @return PokeApiPokemonDTO|null
     */
    public function retrieve(string $name): ?PokeApiPokemonDTO
    {
        $normalizedName = strtolower($name);

        // Step 1: Check cache
        $cachedData = $this->cacheRepository->get($normalizedName);
        
        if ($cachedData !== null) {
            Log::debug('Pokemon cache hit', ['name' => $normalizedName]);
            return PokeApiPokemonDTO::fromArray($cachedData);
        }

        // Step 2: Check if marked as not found
        if ($this->cacheRepository->isNotFound($normalizedName)) {
            Log::debug('Pokemon marked as not found in cache', ['name' => $normalizedName]);
            return null;
        }

        // Step 3: Fetch from PokeAPI
        try {
            Log::debug('Fetching Pokemon from PokeAPI', ['name' => $normalizedName]);
            $pokemon = $this->pokeApiClient->getPokemon($normalizedName);
            
            // Step 4: Store in cache
            $this->cacheRepository->put($normalizedName, $pokemon->toArray());
            
            return $pokemon;
        } catch (PokemonNotFoundException $e) {
            // Store "not found" marker with shorter TTL
            $this->cacheRepository->putNotFound($normalizedName);
            Log::info('Pokemon not found in PokeAPI', ['name' => $normalizedName]);
            return null;
        } catch (\Exception $e) {
            Log::error('Error fetching Pokemon from PokeAPI', [
                'name' => $normalizedName,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Retrieve multiple Pokemon efficiently.
     *
     * @param array $names
     * @return array<string, PokeApiPokemonDTO|null>
     */
    public function retrieveBatch(array $names): array
    {
        $results = [];

        foreach ($names as $name) {
            try {
                $results[$name] = $this->retrieve($name);
            } catch (\Exception $e) {
                Log::error('Error retrieving Pokemon in batch', [
                    'name' => $name,
                    'error' => $e->getMessage(),
                ]);
                $results[$name] = null;
            }
        }

        return $results;
    }
}

