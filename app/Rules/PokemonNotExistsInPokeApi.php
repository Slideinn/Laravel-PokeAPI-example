<?php

namespace App\Rules;

use App\Services\Contracts\PokemonValidationServiceInterface;
use Illuminate\Contracts\Validation\ValidationRule;

class PokemonNotExistsInPokeApi implements ValidationRule
{
    /**
     * Create a new rule instance.
     *
     * @param PokemonValidationServiceInterface $validationService
     * @param int|null $customPokemonId The ID of the custom Pokemon being updated (null for new records)
     */
    public function __construct(
        private readonly PokemonValidationServiceInterface $validationService,
        private readonly ?int $customPokemonId = null
    ) {
    }

    /**
     * Create a new rule instance using the service container.
     *
     * @param int|null $customPokemonId The ID of the custom Pokemon being updated (null for new records)
     * @return self
     */
    public static function make(?int $customPokemonId = null): self
    {
        return app()->make(self::class, [
            'customPokemonId' => $customPokemonId,
        ]);
    }

    /**
     * Run the validation rule.
     *
     * @param  string  $attribute The name of the attribute being validated (example: 'name')
     * @param  mixed  $value The value of the attribute being validated (the Pokemon name from request)
     * @param  \Closure(string, ?string=): void  $fail
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (!is_string($value)) {
            return;
        }

        // If updating, only check PokeAPI if the name is actually changing
        if ($this->customPokemonId !== null) {
            $existingName = $this->validationService->getCustomPokemonNameById($this->customPokemonId);
            if ($existingName && strtolower($existingName) === strtolower($value)) {
                // Name hasnt changed, no need to check PokeAPI
                return;
            }
        }

        // Check if Pokemon exists in PokeAPI using the validation service
        if ($this->validationService->existsInPokeApi($value)) {
            $fail('A Pokemon with this name already exists in PokeAPI.');
        }
    }
}

