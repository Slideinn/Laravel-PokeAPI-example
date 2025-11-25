<?php

namespace App\Integrations\PokeApi\Http;

use App\Integrations\PokeApi\Config\PokeApiConfig;
use App\Integrations\PokeApi\Exceptions\PokeApiException;
use App\Integrations\PokeApi\Exceptions\PokeApiRateLimitException;
use App\Integrations\PokeApi\Exceptions\PokeApiServerException;
use App\Integrations\PokeApi\Exceptions\PokemonNotFoundException;
use App\Integrations\PokeApi\Http\Contracts\HttpClientInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PokeApiHttpClient implements HttpClientInterface
{
    public function __construct(
        private readonly PokeApiConfig $config,
        private readonly RetryStrategy $retryStrategy,
        private readonly CircuitBreaker $circuitBreaker
    ) {
    }

    /**
     * Make a GET request to the specified endpoint.
     *
     * @param string $endpoint
     * @param array $query
     * @return array
     * @throws PokeApiException
     */
    public function get(string $endpoint, array $query = []): array
    {
        $circuitBreakerKey = 'pokeapi';
        
        // Check circuit breaker
        if ($this->circuitBreaker->isOpen(
            $circuitBreakerKey,
            $this->config->circuitBreakerFailureThreshold,
            $this->config->circuitBreakerTimeout
        )) {
            throw new PokeApiServerException('Circuit breaker is open. PokeAPI is temporarily unavailable.');
        }

        $url = rtrim($this->config->baseUrl, '/') . '/' . ltrim($endpoint, '/');

        try {
            $response = $this->retryStrategy->executeWithRetry(
                callback: fn() => $this->makeRequest($url, $query),
                maxRetries: $this->config->retryTimes,
                baseDelayMs: $this->config->retryDelay
            );

            $this->circuitBreaker->recordSuccess($circuitBreakerKey);
            
            return $response;
        } catch (PokeApiException $e) {
            $this->circuitBreaker->recordFailure($circuitBreakerKey, $this->config->circuitBreakerTimeout);
            throw $e;
        }
    }

    /**
     * Make the actual HTTP request.
     *
     * @param string $url
     * @param array $query
     * @return array
     * @throws PokeApiException
     */
    private function makeRequest(string $url, array $query = []): array
    {
        try {
            $response = Http::timeout($this->config->timeout)
                ->get($url, $query);

            if ($response->successful()) {
                return $response->json();
            }

            $this->handleErrorResponse($response->status(), $response->json());
            // Unreachable - handleErrorResponse always throws
            return [];
        } catch (ConnectionException $e) {
            Log::error('PokeAPI connection error', [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);
            throw new PokeApiServerException('Failed to connect to PokeAPI: ' . $e->getMessage());
        } catch (RequestException $e) {
            Log::error('PokeAPI request error', [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);
            throw new PokeApiServerException('PokeAPI request failed: ' . $e->getMessage());
        }
    }

    /**
     * Handle error responses.
     *
     * @param int $statusCode
     * @param array|null $body
     * @return never
     * @throws PokeApiException
     */
    private function handleErrorResponse(int $statusCode, ?array $body): never
    {
        // used match before but IDE threw warnings unreachable code paths 
        if ($statusCode === 404) {
            throw new PokemonNotFoundException($body['name'] ?? 'Unknown');
        }
        
        if ($statusCode === 429) {
            throw new PokeApiRateLimitException();
        }
        
        if (in_array($statusCode, [500, 502, 503, 504], true)) {
            throw new PokeApiServerException("PokeAPI server error: HTTP {$statusCode}");
        }
        
        throw new PokeApiException(
            "PokeAPI error: HTTP {$statusCode}",
            $statusCode
        );
    }
}

