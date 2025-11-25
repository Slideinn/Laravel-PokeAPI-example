<?php

namespace App\Services;

use App\DTOs\BannedPokemonDTO;
use App\Repositories\Contracts\BannedPokemonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BannedPokemonService
{
    public function __construct(
        private readonly BannedPokemonRepositoryInterface $repository
    ) {
    }

    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getAll($perPage);
    }

    public function create(array $data): BannedPokemonDTO
    {
        $bannedPokemon = $this->repository->create($data);
        
        return BannedPokemonDTO::fromModel($bannedPokemon);
    }

    public function deleteByName(string $name): bool
    {
        return $this->repository->deleteByName($name);
    }

    public function isBanned(string $name): bool
    {
        return $this->repository->isBanned($name);
    }

    public function filterBanned(array $names): array
    {
        return $this->repository->filterBanned($names);
    }
}

