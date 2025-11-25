<?php

namespace App\Integrations\PokeApi\Contracts;

use App\Integrations\PokeApi\DTOs\PokeApiPokemonDTO;
use App\Integrations\PokeApi\Exceptions\PokeApiException;

interface PokeApiClientInterface
{
    /**
     * Get Pokemon by name.
     *
     * @param string $name
     * @return PokeApiPokemonDTO
     * @throws PokeApiException
     */
    public function getPokemon(string $name): PokeApiPokemonDTO;

    /**
     * Check if Pokemon exists in PokeAPI.
     *
     * @param string $name
     * @return bool
     */
    public function pokemonExists(string $name): bool;
}

