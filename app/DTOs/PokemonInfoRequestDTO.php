<?php

namespace App\DTOs;

readonly class PokemonInfoRequestDTO
{
    public function __construct(
        public array $names,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            names: $data['names'] ?? [],
        );
    }
}

