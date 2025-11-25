<?php

namespace App\Providers;

use App\Integrations\PokeApi\Config\PokeApiConfig;
use App\Integrations\PokeApi\Contracts\PokeApiClientInterface;
use App\Integrations\PokeApi\Http\CircuitBreaker;
use App\Integrations\PokeApi\Http\Contracts\HttpClientInterface;
use App\Integrations\PokeApi\Http\PokeApiHttpClient;
use App\Integrations\PokeApi\Http\RetryStrategy;
use App\Integrations\PokeApi\PokeApiClient;
use App\Integrations\PokeApi\Transformers\PokemonResponseTransformer;
use Illuminate\Support\ServiceProvider;

class PokeApiServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register PokeAPI config
        $this->app->singleton(PokeApiConfig::class, function () {
            return PokeApiConfig::fromArray(config('pokeapi'));
        });

        // Register HTTP client dependencies
        $this->app->singleton(RetryStrategy::class);
        $this->app->singleton(CircuitBreaker::class);

        // Register HTTP client
        $this->app->singleton(HttpClientInterface::class, function ($app) {
            return new PokeApiHttpClient(
                config: $app->make(PokeApiConfig::class),
                retryStrategy: $app->make(RetryStrategy::class),
                circuitBreaker: $app->make(CircuitBreaker::class)
            );
        });

        // Register transformer
        $this->app->singleton(PokemonResponseTransformer::class);

        // Register PokeAPI client
        $this->app->singleton(PokeApiClientInterface::class, function ($app) {
            return new PokeApiClient(
                httpClient: $app->make(HttpClientInterface::class),
                transformer: $app->make(PokemonResponseTransformer::class),
                config: $app->make(PokeApiConfig::class)
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

