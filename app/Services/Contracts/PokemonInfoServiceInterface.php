<?php

namespace App\Services\Contracts;

use App\DTOs\PokemonInfoResponseDTO;

interface PokemonInfoServiceInterface
{
    /**
     * Get Pokemon information for multiple Pokemon names.
     *
     * @param array $names
     * @return PokemonInfoResponseDTO
     */
    public function getPokemonInfo(array $names): PokemonInfoResponseDTO;
}

