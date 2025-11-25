<?php

namespace App\DTOs;

readonly class CustomPokemonDTO
{
    public function __construct(
        public int $id,
        public string $name,
        public array $data,
        public ?string $createdAt = null,
        public ?string $updatedAt = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            data: $data['data'],
            createdAt: $data['created_at'] ?? null,
            updatedAt: $data['updated_at'] ?? null,
        );
    }

    /**
     * Create DTO from model.
     *
     * @param \App\Models\CustomPokemon $model
     * @return self
     */
    public static function fromModel(\App\Models\CustomPokemon $model): self
    {
        return new self(
            id: $model->id,
            name: $model->name,
            data: $model->data,
            createdAt: $model->created_at?->toIso8601String(),
            updatedAt: $model->updated_at?->toIso8601String(),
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
            'data' => $this->data,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}

