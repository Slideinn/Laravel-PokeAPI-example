<?php

namespace App\Repositories\Contracts;

use App\Models\BannedPokemon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface BannedPokemonRepositoryInterface
{
    public function getAll(int $perPage = 15): LengthAwarePaginator;

    public function getAllNames(): Collection;

    public function isBanned(string $name): bool;

    public function findByName(string $name): ?BannedPokemon;

    public function create(array $data): BannedPokemon;

    public function deleteByName(string $name): bool;

    public function filterBanned(array $names): array;
}

