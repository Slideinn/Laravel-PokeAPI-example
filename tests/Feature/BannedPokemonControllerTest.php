<?php

namespace Tests\Feature;

use App\Models\BannedPokemon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BannedPokemonControllerTest extends TestCase
{
    use RefreshDatabase;

    private string $secretKey;

    protected function setUp(): void
    {
        parent::setUp();
        $this->secretKey = 'test-secret-key-123';
        config(['app.super_secret_key' => $this->secretKey]);
    }

    private function getAuthHeaders(): array
    {
        return [
            'X-SUPER-SECRET-KEY' => $this->secretKey,
        ];
    }

    public function test_get_banned_pokemons_requires_authentication(): void
    {
        $response = $this->getJson('/api/banned');

        $response->assertStatus(401);
        $response->assertJson([
            'message' => 'Missing authentication header.',
            'error' => 'X-SUPER-SECRET-KEY header is required.',
        ]);
    }

    public function test_get_banned_pokemons_with_invalid_key(): void
    {
        $response = $this->getJson('/api/banned', [
            'X-SUPER-SECRET-KEY' => 'invalid-key',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => 'Invalid authentication credentials.',
            'error' => 'The provided secret key is invalid.',
        ]);
    }

    public function test_get_banned_pokemons_returns_empty_list(): void
    {
        $response = $this->getJson('/api/banned', $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [],
        ]);
    }

    public function test_get_banned_pokemons_returns_list_with_pagination(): void
    {
        BannedPokemon::factory()->count(5)->create();

        $response = $this->getJson('/api/banned?per_page=3', $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'created_at'],
            ],
            'links',
            'meta',
        ]);
        $this->assertCount(3, $response->json('data'));
    }

    public function test_store_banned_pokemon_requires_authentication(): void
    {
        $response = $this->postJson('/api/banned', [
            'name' => 'pikachu',
        ]);

        $response->assertStatus(401);
    }

    public function test_store_banned_pokemon_with_invalid_key(): void
    {
        $response = $this->postJson('/api/banned', [
            'name' => 'pikachu',
        ], [
            'X-SUPER-SECRET-KEY' => 'invalid-key',
        ]);

        $response->assertStatus(401);
    }

    public function test_store_banned_pokemon_requires_name(): void
    {
        $response = $this->postJson('/api/banned', [], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_store_banned_pokemon_validates_name_format(): void
    {
        $response = $this->postJson('/api/banned', [
            'name' => 'pikachu!@#',
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_store_banned_pokemon_creates_successfully(): void
    {
        $response = $this->postJson('/api/banned', [
            'name' => 'pikachu',
        ], $this->getAuthHeaders());

        $response->assertStatus(201);
        $response->assertJson([
            'message' => 'Pokemon has been added to the banned list.',
            'data' => [
                'name' => 'pikachu',
            ],
        ]);
        $response->assertJsonStructure([
            'data' => ['id', 'name', 'created_at'],
        ]);

        $this->assertDatabaseHas('banned_pokemons', [
            'name' => 'pikachu',
        ]);
    }

    public function test_store_banned_pokemon_prevents_duplicates(): void
    {
        BannedPokemon::factory()->create(['name' => 'pikachu']);

        $response = $this->postJson('/api/banned', [
            'name' => 'pikachu',
        ], $this->getAuthHeaders());

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_delete_banned_pokemon_requires_authentication(): void
    {
        $response = $this->deleteJson('/api/banned/pikachu');

        $response->assertStatus(401);
    }

    public function test_delete_banned_pokemon_with_invalid_key(): void
    {
        $response = $this->deleteJson('/api/banned/pikachu', [], [
            'X-SUPER-SECRET-KEY' => 'invalid-key',
        ]);

        $response->assertStatus(401);
    }

    public function test_delete_banned_pokemon_returns_not_found(): void
    {
        $response = $this->deleteJson('/api/banned/nonexistent', [], $this->getAuthHeaders());

        $response->assertStatus(404);
        $response->assertJson([
            'message' => 'Pokemon not found in banned list.',
        ]);
    }

    public function test_delete_banned_pokemon_deletes_successfully(): void
    {
        $pokemon = BannedPokemon::factory()->create(['name' => 'pikachu']);

        $response = $this->deleteJson('/api/banned/pikachu', [], $this->getAuthHeaders());

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Pokemon has been removed from the banned list.',
        ]);

        $this->assertDatabaseMissing('banned_pokemons', [
            'id' => $pokemon->id,
        ]);
    }
}

