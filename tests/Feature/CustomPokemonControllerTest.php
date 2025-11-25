<?php

namespace Tests\Feature;

use App\Models\CustomPokemon;
use App\Integrations\PokeApi\Contracts\PokeApiClientInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class CustomPokemonControllerTest extends TestCase
{
    use RefreshDatabase;

    private string $secretKey;

    protected function setUp(): void
    {
        parent::setUp();

        $this->secretKey = 'test-secret-key-123';
        config(['app.super_secret_key' => $this->secretKey]);

        // Mocking PokeApiClient to always return false (Pokemon does not exist in PokeAPI)
        $mockPokeApiClient = Mockery::mock(PokeApiClientInterface::class);
        $mockPokeApiClient->shouldReceive('pokemonExists')
            ->andReturn(false);
        $this->app->instance(PokeApiClientInterface::class, $mockPokeApiClient);
    }

    private function getAuthHeaders(): array
    {
        return [
            'X-SUPER-SECRET-KEY' => $this->secretKey,
        ];
    }

    public function test_get_custom_pokemons_requires_authentication(): void
    {
        $response = $this->getJson('/api/custom');

        $response->assertStatus(401);
    }

    public function test_get_custom_pokemons_with_invalid_key(): void
    {
        $response = $this->getJson('/api/custom', [
            'X-SUPER-SECRET-KEY' => 'invalid-key',
        ]);

        $response->assertStatus(401);
    }

    public function test_get_custom_pokemons_returns_empty_list(): void
    {
        $response = $this->getJson('/api/custom', $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [],
        ]);
    }

    public function test_get_custom_pokemons_returns_list_with_pagination(): void
    {
        CustomPokemon::factory()->count(5)->create();

        $response = $this->getJson('/api/custom?per_page=3', $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'data', 'created_at', 'updated_at'],
            ],
            'links',
            'meta',
        ]);
        $this->assertCount(3, $response->json('data'));
    }

    public function test_store_custom_pokemon_requires_authentication(): void
    {
        $response = $this->postJson('/api/custom', [
            'name' => 'mycustompokemon',
            'data' => ['height' => 10],
        ]);

        $response->assertStatus(401);
    }

    public function test_store_custom_pokemon_requires_name(): void
    {
        $response = $this->postJson('/api/custom', [
            'data' => ['height' => 10],
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_store_custom_pokemon_requires_data(): void
    {
        $response = $this->postJson('/api/custom', [
            'name' => 'mycustompokemon',
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['data']);
    }

    public function test_store_custom_pokemon_validates_name_format(): void
    {
        $response = $this->postJson('/api/custom', [
            'name' => 'mycustompokemon!@#',
            'data' => ['height' => 10],
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_store_custom_pokemon_validates_data_is_array(): void
    {
        $response = $this->postJson('/api/custom', [
            'name' => 'mycustompokemon',
            'data' => 'not-an-array',
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['data']);
    }

    public function test_store_custom_pokemon_prevents_duplicates(): void
    {
        CustomPokemon::factory()->create(['name' => 'mycustompokemon']);

        $response = $this->postJson('/api/custom', [
            'name' => 'mycustompokemon',
            'data' => ['height' => 10],
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_store_custom_pokemon_creates_successfully(): void
    {
        $pokemonData = [
            'height' => 10,
            'weight' => 50,
            'types' => [['type' => ['name' => 'fire']]],
        ];

        $response = $this->postJson('/api/custom', [
            'name' => 'mycustompokemon',
            'data' => $pokemonData,
        ], $this->getAuthHeaders());

        $response->assertStatus(201);
        $response->assertJson([
            'message' => 'Custom Pokemon created successfully.',
            'data' => [
                'name' => 'mycustompokemon',
                'data' => $pokemonData,
            ],
        ]);
        $response->assertJsonStructure([
            'data' => ['id', 'name', 'data', 'created_at', 'updated_at'],
        ]);

        $this->assertDatabaseHas('custom_pokemons', [
            'name' => 'mycustompokemon',
        ]);
    }

    public function test_show_custom_pokemon_requires_authentication(): void
    {
        $pokemon = CustomPokemon::factory()->create();

        $response = $this->getJson("/api/custom/{$pokemon->id}");

        $response->assertStatus(401);
    }

    public function test_show_custom_pokemon_returns_not_found(): void
    {
        $response = $this->getJson('/api/custom/999', $this->getAuthHeaders());

        $response->assertStatus(404);
        $response->assertJson([
            'message' => 'Custom Pokemon not found.',
        ]);
    }

    public function test_show_custom_pokemon_returns_successfully(): void
    {
        $pokemon = CustomPokemon::factory()->create();

        $response = $this->getJson("/api/custom/{$pokemon->id}", $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => ['id', 'name', 'data', 'created_at', 'updated_at'],
        ]);
        $response->assertJson([
            'data' => [
                'id' => $pokemon->id,
                'name' => $pokemon->name,
            ],
        ]);
    }

    public function test_update_custom_pokemon_requires_authentication(): void
    {
        $pokemon = CustomPokemon::factory()->create();

        $response = $this->putJson("/api/custom/{$pokemon->id}", [
            'name' => 'updatedname',
        ]);

        $response->assertStatus(401);
    }

    public function test_update_custom_pokemon_returns_not_found(): void
    {
        $response = $this->putJson('/api/custom/999', [
            'name' => 'updatedname',
        ], $this->getAuthHeaders());

        $response->assertStatus(404);
    }

    public function test_update_custom_pokemon_validates_name_format(): void
    {
        $pokemon = CustomPokemon::factory()->create();

        $response = $this->putJson("/api/custom/{$pokemon->id}", [
            'name' => 'updatedname!@#',
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_update_custom_pokemon_validates_data_is_array(): void
    {
        $pokemon = CustomPokemon::factory()->create();

        $response = $this->putJson("/api/custom/{$pokemon->id}", [
            'data' => 'not-an-array',
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['data']);
    }

    public function test_update_custom_pokemon_updates_name_successfully(): void
    {
        $pokemon = CustomPokemon::factory()->create(['name' => 'oldname']);

        $response = $this->putJson("/api/custom/{$pokemon->id}", [
            'name' => 'newname',
        ], $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Custom Pokemon updated successfully.',
            'data' => [
                'name' => 'newname',
            ],
        ]);

        $this->assertDatabaseHas('custom_pokemons', [
            'id' => $pokemon->id,
            'name' => 'newname',
        ]);
    }

    public function test_update_custom_pokemon_updates_data_successfully(): void
    {
        $pokemon = CustomPokemon::factory()->create();
        $newData = ['height' => 20, 'weight' => 100];

        $response = $this->putJson("/api/custom/{$pokemon->id}", [
            'data' => $newData,
        ], $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Custom Pokemon updated successfully.',
        ]);

        $pokemon->refresh();
        $this->assertEquals($newData, $pokemon->data);
    }

    public function test_update_custom_pokemon_updates_both_fields_successfully(): void
    {
        $pokemon = CustomPokemon::factory()->create();
        $newData = ['height' => 20, 'weight' => 100];

        $response = $this->putJson("/api/custom/{$pokemon->id}", [
            'name' => 'updatedname',
            'data' => $newData,
        ], $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Custom Pokemon updated successfully.',
            'data' => [
                'name' => 'updatedname',
            ],
        ]);

        $pokemon->refresh();
        $this->assertEquals('updatedname', $pokemon->name);
        $this->assertEquals($newData, $pokemon->data);
    }

    public function test_delete_custom_pokemon_requires_authentication(): void
    {
        $pokemon = CustomPokemon::factory()->create();

        $response = $this->deleteJson("/api/custom/{$pokemon->id}");

        $response->assertStatus(401);
    }

    public function test_delete_custom_pokemon_returns_not_found(): void
    {
        $response = $this->deleteJson('/api/custom/999', [], $this->getAuthHeaders());

        $response->assertStatus(404);
        $response->assertJson([
            'message' => 'Custom Pokemon not found.',
        ]);
    }

    public function test_delete_custom_pokemon_deletes_successfully(): void
    {
        $pokemon = CustomPokemon::factory()->create();

        $response = $this->deleteJson("/api/custom/{$pokemon->id}", [], $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Custom Pokemon deleted successfully.',
        ]);

        $this->assertDatabaseMissing('custom_pokemons', [
            'id' => $pokemon->id,
        ]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}

