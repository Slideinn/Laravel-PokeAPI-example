<?php

namespace App\DTOs;

readonly class PokemonInfoResponseDTO
{
    public function __construct(
        public array $pokemons,
        public array $notFound,
        public int $totalRequested,
        public int $totalFound,
    ) {
    }

    public function toArray(): array
    {
        return [
            'pokemons' => $this->pokemons,
            'not_found' => $this->notFound,
            'total_requested' => $this->totalRequested,
            'total_found' => $this->totalFound,
        ];
    }
}

