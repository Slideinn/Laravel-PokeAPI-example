<?php

namespace App\Integrations\PokeApi\Exceptions;

class PokemonNotFoundException extends PokeApiException
{
    public function __construct(string $pokemonName)
    {
        parent::__construct(
            message: "Pokemon '{$pokemonName}' not found in PokeAPI.",
            code: 404
        );
    }
}

