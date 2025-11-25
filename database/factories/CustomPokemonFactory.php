<?php

namespace Database\Factories;

use App\Models\CustomPokemon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CustomPokemon>
 */
class CustomPokemonFactory extends Factory
{
    protected $model = CustomPokemon::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => strtolower($this->faker->unique()->word()),
            'data' => [
                'height' => $this->faker->numberBetween(10, 200),
                'weight' => $this->faker->numberBetween(10, 1000),
                'types' => [
                    ['type' => ['name' => 'fire']],
                ],
                'abilities' => [
                    ['ability' => ['name' => 'blaze']],
                ],
            ],
        ];
    }
}

