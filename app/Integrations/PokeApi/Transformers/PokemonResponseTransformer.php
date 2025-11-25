<?php

namespace App\Integrations\PokeApi\Transformers;

use App\Integrations\PokeApi\DTOs\PokeApiPokemonDTO;
use App\Integrations\PokeApi\Transformers\Contracts\TransformerInterface;

class PokemonResponseTransformer implements TransformerInterface
{
    public function transform(array $data): PokeApiPokemonDTO
    {
        return PokeApiPokemonDTO::fromArray([
            'id' => $data['id'],
            'name' => $data['name'],
            'base_experience' => $data['base_experience'] ?? 0,
            'height' => $data['height'] ?? 0,
            'weight' => $data['weight'] ?? 0,
            'abilities' => $this->transformAbilities($data['abilities'] ?? []),
            'types' => $this->transformTypes($data['types'] ?? []),
            'stats' => $this->transformStats($data['stats'] ?? []),
            'sprites' => $this->transformSprites($data['sprites'] ?? []),
            'moves' => $this->transformMoves($data['moves'] ?? []),
        ]);
    }

    private function transformAbilities(array $abilities): array
    {
        return array_map(function ($ability) {
            return [
                'name' => $ability['ability']['name'] ?? null,
                'is_hidden' => $ability['is_hidden'] ?? false,
                'slot' => $ability['slot'] ?? null,
            ];
        }, $abilities);
    }

    private function transformTypes(array $types): array
    {
        return array_map(function ($type) {
            return [
                'name' => $type['type']['name'] ?? null,
                'slot' => $type['slot'] ?? null,
            ];
        }, $types);
    }

    private function transformStats(array $stats): array
    {
        return array_map(function ($stat) {
            return [
                'name' => $stat['stat']['name'] ?? null,
                'base_stat' => $stat['base_stat'] ?? 0,
                'effort' => $stat['effort'] ?? 0,
            ];
        }, $stats);
    }

    private function transformSprites(array $sprites): array
    {
        return [
            'front_default' => $sprites['front_default'] ?? null,
            'front_shiny' => $sprites['front_shiny'] ?? null,
            'back_default' => $sprites['back_default'] ?? null,
            'back_shiny' => $sprites['back_shiny'] ?? null,
        ];
    }

    /**
     * Transform moves array (limit to first 20 for performance).
     *
     * @param array $moves
     * @return array
     */
    private function transformMoves(array $moves): array
    {
        return array_slice(array_map(function ($move) {
            return [
                'name' => $move['move']['name'] ?? null,
            ];
        }, $moves), 0, 20);
    }
}

