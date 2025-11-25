<?php

namespace App\Integrations\PokeApi;

use App\Integrations\PokeApi\Config\PokeApiConfig;
use App\Integrations\PokeApi\Contracts\PokeApiClientInterface;
use App\Integrations\PokeApi\DTOs\PokeApiPokemonDTO;
use App\Integrations\PokeApi\Exceptions\PokeApiException;
use App\Integrations\PokeApi\Exceptions\PokemonNotFoundException;
use App\Integrations\PokeApi\Http\Contracts\HttpClientInterface;
use App\Integrations\PokeApi\Transformers\PokemonResponseTransformer;

class PokeApiClient implements PokeApiClientInterface
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly PokemonResponseTransformer $transformer,
        private readonly PokeApiConfig $config
    ) {
    }

    /**
     * Get Pokemon by name.
     *
     * @param string $name
     * @return PokeApiPokemonDTO
     * @throws PokeApiException
     */
    public function getPokemon(string $name): PokeApiPokemonDTO
    {
        $normalizedName = strtolower($name);
        $response = $this->httpClient->get("pokemon/{$normalizedName}");
        
        return $this->transformer->transform($response);
    }

    /**
     * Check if Pokemon exists in PokeAPI.
     *
     * @param string $name
     * @return bool
     */
    public function pokemonExists(string $name): bool
    {
        try {
            $this->getPokemon($name);
            return true;
        } catch (PokemonNotFoundException) {
            return false;
        } catch (PokeApiException) {
            // On other errors, assume it might exist (don't block on API issues)
            return true;
        }
    }
}

