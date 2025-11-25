<?php

namespace App\Services;

use App\DTOs\CustomPokemonDTO;
use App\Repositories\Contracts\CustomPokemonRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomPokemonService
{
    public function __construct(
        private readonly CustomPokemonRepositoryInterface $repository
    ) {
    }

    public function getAll(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->getAll($perPage);
    }

    public function getById(int $id): ?CustomPokemonDTO
    {
        $customPokemon = $this->repository->findById($id);
        
        return $customPokemon ? CustomPokemonDTO::fromModel($customPokemon) : null;
    }

    public function create(array $data): CustomPokemonDTO
    {
        $customPokemon = $this->repository->create($data);
        
        return CustomPokemonDTO::fromModel($customPokemon);
    }

    public function update(int $id, array $data): ?CustomPokemonDTO
    {
        try {
            $customPokemon = $this->repository->update($id, $data);
            
            return CustomPokemonDTO::fromModel($customPokemon);
        } catch (\RuntimeException $e) {
            return null;
        }
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getByName(string $name): ?CustomPokemonDTO
    {
        $customPokemon = $this->repository->findByName($name);
        
        return $customPokemon ? CustomPokemonDTO::fromModel($customPokemon) : null;
    }
}

