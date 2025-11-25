<?php

namespace Tests\Feature;

use App\DTOs\PokemonInfoResponseDTO;
use App\Models\BannedPokemon;
use App\Models\CustomPokemon;
use App\Services\Contracts\PokemonInfoServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Tests\TestCase;

class PokemonInfoControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_get_pokemon_info_requires_names(): void
    {
        $response = $this->postJson('/api/info', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['names']);
    }

    public function test_get_pokemon_info_validates_names_is_array(): void
    {
        $response = $this->postJson('/api/info', [
            'names' => 'pikachu',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['names']);
    }

    public function test_get_pokemon_info_validates_names_max_count(): void
    {
        $names = array_fill(0, 101, 'pikachu');

        $response = $this->postJson('/api/info', [
            'names' => $names,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['names']);
    }

    public function test_get_pokemon_info_validates_name_format(): void
    {
        $response = $this->postJson('/api/info', [
            'names' => ['pikachu!@#'],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['names.0']);
    }

    public function test_get_pokemon_info_filters_banned_pokemon(): void
    {
        BannedPokemon::factory()->create(['name' => 'pikachu']);

        $mockService = Mockery::mock(PokemonInfoServiceInterface::class);
        $mockService->shouldReceive('getPokemonInfo')
            ->once()
            ->with(['pikachu', 'charizard'])
            ->andReturn(new PokemonInfoResponseDTO(
                pokemons: [],
                notFound: ['charizard'],
                totalRequested: 2,
                totalFound: 0
            ));

        $this->app->instance(PokemonInfoServiceInterface::class, $mockService);

        $response = $this->postJson('/api/info', [
            'names' => ['pikachu', 'charizard'],
        ]);

        $response->assertStatus(200);
    }

    public function test_get_pokemon_info_returns_successful_response(): void
    {
        $mockService = Mockery::mock(PokemonInfoServiceInterface::class);
        $mockService->shouldReceive('getPokemonInfo')
            ->once()
            ->with(['pikachu', 'charizard'])
            ->andReturn(new PokemonInfoResponseDTO(
                pokemons: [
                    [
                        'id' => 25,
                        'name' => 'pikachu',
                        'height' => 4,
                        'weight' => 60,
                        'is_custom' => false,
                    ],
                    [
                        'id' => 6,
                        'name' => 'charizard',
                        'height' => 17,
                        'weight' => 905,
                        'is_custom' => false,
                    ],
                ],
                notFound: [],
                totalRequested: 2,
                totalFound: 2
            ));

        $this->app->instance(PokemonInfoServiceInterface::class, $mockService);

        $response = $this->postJson('/api/info', [
            'names' => ['pikachu', 'charizard'],
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'pokemons',
            'not_found',
            'total_requested',
            'total_found',
        ]);
        $response->assertJson([
            'total_requested' => 2,
            'total_found' => 2,
        ]);
    }

    public function test_get_pokemon_info_handles_not_found_pokemon(): void
    {
        $mockService = Mockery::mock(PokemonInfoServiceInterface::class);
        $mockService->shouldReceive('getPokemonInfo')
            ->once()
            ->with(['nonexistent'])
            ->andReturn(new PokemonInfoResponseDTO(
                pokemons: [],
                notFound: ['nonexistent'],
                totalRequested: 1,
                totalFound: 0
            ));

        $this->app->instance(PokemonInfoServiceInterface::class, $mockService);

        $response = $this->postJson('/api/info', [
            'names' => ['nonexistent'],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'not_found' => ['nonexistent'],
            'total_requested' => 1,
            'total_found' => 0,
        ]);
    }

    public function test_get_pokemon_info_handles_mixed_results(): void
    {
        $mockService = Mockery::mock(PokemonInfoServiceInterface::class);
        $mockService->shouldReceive('getPokemonInfo')
            ->once()
            ->with(['pikachu', 'nonexistent'])
            ->andReturn(new PokemonInfoResponseDTO(
                pokemons: [
                    [
                        'id' => 25,
                        'name' => 'pikachu',
                        'height' => 4,
                        'weight' => 60,
                        'is_custom' => false,
                    ],
                ],
                notFound: ['nonexistent'],
                totalRequested: 2,
                totalFound: 1
            ));

        $this->app->instance(PokemonInfoServiceInterface::class, $mockService);

        $response = $this->postJson('/api/info', [
            'names' => ['pikachu', 'nonexistent'],
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'total_requested' => 2,
            'total_found' => 1,
        ]);
        $this->assertCount(1, $response->json('pokemons'));
        $this->assertCount(1, $response->json('not_found'));
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}

