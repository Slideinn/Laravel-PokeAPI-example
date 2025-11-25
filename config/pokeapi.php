<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PokeAPI Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the PokeAPI service.
    |
    */

    'base_url' => env('POKEAPI_BASE_URL', 'https://pokeapi.co/api/v2'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Client Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the HTTP client used to communicate with PokeAPI.
    |
    */

    'http' => [
        'timeout' => env('POKEAPI_TIMEOUT', 30),
        'retry_times' => env('POKEAPI_RETRY_TIMES', 3),
        'retry_delay' => env('POKEAPI_RETRY_DELAY', 1000), // milliseconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Circuit Breaker Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the circuit breaker pattern to prevent cascading failures.
    |
    */

    'circuit_breaker' => [
        'failure_threshold' => env('POKEAPI_CIRCUIT_BREAKER_FAILURE_THRESHOLD', 5),
        'timeout' => env('POKEAPI_CIRCUIT_BREAKER_TIMEOUT', 60), // seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Cache configuration for Pokemon data.
    |
    */

    'cache' => [
        'ttl' => env('POKEAPI_CACHE_TTL', 86400), // 24 hours in seconds
        'prefix' => 'pokemon',
        'not_found_ttl' => env('POKEAPI_CACHE_NOT_FOUND_TTL', 3600), // 1 hour for 404s
    ],
];

