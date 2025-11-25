<?php

namespace App\DTOs;

readonly class BannedPokemonDTO
{
    public function __construct(
        public string $name,
        public ?int $id = null,
        public ?string $createdAt = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            id: $data['id'] ?? null,
            createdAt: $data['created_at'] ?? null,
        );
    }

    public static function fromModel(\App\Models\BannedPokemon $model): self
    {
        return new self(
            name: $model->name,
            id: $model->id,
            createdAt: $model->created_at?->toIso8601String(),
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'created_at' => $this->createdAt,
        ], fn($value) => $value !== null);
    }
}

