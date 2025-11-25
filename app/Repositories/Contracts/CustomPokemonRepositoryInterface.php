<?php

namespace App\Repositories\Contracts;

use App\Models\CustomPokemon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomPokemonRepositoryInterface
{
    public function getAll(int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?CustomPokemon;

    public function findByName(string $name): ?CustomPokemon;

    public function existsByName(string $name): bool;

    public function create(array $data): CustomPokemon;

    public function update(int $id, array $data): CustomPokemon;

    public function delete(int $id): bool;

    public function getAllNames(): array;
}

