<?php

namespace App\Services;

use App\DTOs\PokemonInfoResponseDTO;
use App\Repositories\Contracts\BannedPokemonRepositoryInterface;
use App\Repositories\Contracts\CustomPokemonRepositoryInterface;
use App\Services\Contracts\PokemonInfoServiceInterface;
use App\Services\Strategies\DataRetrievalStrategy;

class PokemonInfoService implements PokemonInfoServiceInterface
{
    public function __construct(
        private readonly DataRetrievalStrategy $dataRetrievalStrategy,
        private readonly BannedPokemonRepositoryInterface $bannedPokemonRepository,
        private readonly CustomPokemonRepositoryInterface $customPokemonRepository
    ) {
    }

    /**
     * Get Pokemon information for multiple Pokemon names.
     *
     * @param array $names
     * @return PokemonInfoResponseDTO
     */
    public function getPokemonInfo(array $names): PokemonInfoResponseDTO
    {
        // Filter out banned Pokemon
        $allowedNames = $this->bannedPokemonRepository->filterBanned($names);
        
        // Retrieve Pokemon data
        $results = $this->dataRetrievalStrategy->retrieveBatch($allowedNames);
        
        // Get custom Pokemon for requested names
        $customPokemons = [];
        foreach ($allowedNames as $name) {
            $customPokemon = $this->customPokemonRepository->findByName(strtolower($name));
            if ($customPokemon) {
                $customPokemons[strtolower($name)] = $customPokemon;
            }
        }
        
        // Separate found and not found Pokemon
        $pokemons = [];
        $notFound = [];
        
        foreach ($results as $name => $pokemon) {
            $normalizedName = strtolower($name);
            
            // Check if custom Pokemon exists for this name
            if (isset($customPokemons[$normalizedName])) {
                $customPokemon = $customPokemons[$normalizedName];
                $pokemons[] = array_merge($customPokemon->data, [
                    'id' => $customPokemon->id,
                    'name' => $customPokemon->name,
                    'is_custom' => true,
                ]);
            } elseif ($pokemon !== null) {
                $pokemons[] = array_merge($pokemon->toArray(), [
                    'is_custom' => false,
                ]);
            } else {
                $notFound[] = $name;
            }
        }
        
        return new PokemonInfoResponseDTO(
            pokemons: $pokemons,
            notFound: $notFound,
            totalRequested: count($names),
            totalFound: count($pokemons)
        );
    }
}

