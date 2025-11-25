<?php

namespace App\Services\Contracts;

interface PokemonValidationServiceInterface
{
    /**
     * Check if Pokemon name already exists (in custom Pokemon or PokeAPI).
     *
     * @param string $name
     * @return bool
     */
    public function nameExists(string $name): bool;

    public function existsInPokeApi(string $name): bool;

    public function getCustomPokemonNameById(int $id): ?string;
}

