<?php

namespace App\Integrations\PokeApi\DTOs;

readonly class PokeApiPokemonDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public int $baseExperience,
        public int $height,
        public int $weight,
        public array $abilities,
        public array $types,
        public array $stats,
        public array $sprites,
        public array $moves,
    ) {
    }

    /**
     * Create DTO from PokeAPI response array.
     *
     * @param array $data
     * @return self
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            baseExperience: $data['base_experience'] ?? 0,
            height: $data['height'] ?? 0,
            weight: $data['weight'] ?? 0,
            abilities: $data['abilities'] ?? [],
            types: $data['types'] ?? [],
            stats: $data['stats'] ?? [],
            sprites: $data['sprites'] ?? [],
            moves: $data['moves'] ?? [],
        );
    }

    /**
     * Convert to array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'base_experience' => $this->baseExperience,
            'height' => $this->height,
            'weight' => $this->weight,
            'abilities' => $this->abilities,
            'types' => $this->types,
            'stats' => $this->stats,
            'sprites' => $this->sprites,
            'moves' => $this->moves,
        ];
    }
}

