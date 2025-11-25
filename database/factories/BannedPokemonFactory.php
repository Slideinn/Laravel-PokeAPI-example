<?php

namespace Database\Factories;

use App\Models\BannedPokemon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BannedPokemon>
 */
class BannedPokemonFactory extends Factory
{
    protected $model = BannedPokemon::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => strtolower($this->faker->unique()->word()),
        ];
    }
}

