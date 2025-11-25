<?php

namespace App\Providers;

use App\Repositories\BannedPokemonRepository;
use App\Repositories\Contracts\BannedPokemonRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            BannedPokemonRepositoryInterface::class,
            BannedPokemonRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\PokemonCacheRepositoryInterface::class,
            \App\Repositories\PokemonCacheRepository::class
        );

        $this->app->bind(
            \App\Services\Contracts\PokemonInfoServiceInterface::class,
            \App\Services\PokemonInfoService::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\CustomPokemonRepositoryInterface::class,
            \App\Repositories\CustomPokemonRepository::class
        );

        $this->app->bind(
            \App\Services\Contracts\PokemonValidationServiceInterface::class,
            \App\Services\PokemonValidationService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
