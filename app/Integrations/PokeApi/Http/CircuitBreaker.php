<?php

namespace App\Integrations\PokeApi\Http;

use Illuminate\Support\Facades\Cache;

class CircuitBreaker
{
    private const CACHE_KEY_PREFIX = 'pokeapi:circuit_breaker:';
    private const STATE_OPEN = 'open';
    private const STATE_CLOSED = 'closed';
    private const STATE_HALF_OPEN = 'half_open';

    /**
     * Check if the circuit breaker allows the request.
     *
     * @param string $key
     * @param int $failureThreshold
     * @param int $timeoutSeconds
     * @return bool
     */
    public function isOpen(string $key, int $failureThreshold, int $timeoutSeconds): bool
    {
        $stateKey = self::CACHE_KEY_PREFIX . $key . ':state';
        $failureCountKey = self::CACHE_KEY_PREFIX . $key . ':failures';

        $state = Cache::get($stateKey, self::STATE_CLOSED);
        $failureCount = Cache::get($failureCountKey, 0);

        // If circuit is open, check if timeout has passed
        if ($state === self::STATE_OPEN) {
            $lastFailureTime = Cache::get(self::CACHE_KEY_PREFIX . $key . ':last_failure', 0);
            
            if (time() - $lastFailureTime >= $timeoutSeconds) {
                // Move to half-open state
                Cache::put($stateKey, self::STATE_HALF_OPEN, $timeoutSeconds);
                return false;
            }
            
            return true;
        }

        // If failure threshold exceeded, open the circuit
        if ($failureCount >= $failureThreshold) {
            Cache::put($stateKey, self::STATE_OPEN, $timeoutSeconds);
            Cache::put(self::CACHE_KEY_PREFIX . $key . ':last_failure', time(), $timeoutSeconds);
            return true;
        }

        return false;
    }

    /**
     * Record a successful request.
     *
     * @param string $key
     * @return void
     */
    public function recordSuccess(string $key): void
    {
        $stateKey = self::CACHE_KEY_PREFIX . $key . ':state';
        $failureCountKey = self::CACHE_KEY_PREFIX . $key . ':failures';

        // Reset failure count and close circuit
        Cache::forget($failureCountKey);
        Cache::put($stateKey, self::STATE_CLOSED, 3600);
    }

    /**
     * Record a failed request.
     *
     * @param string $key
     * @param int $timeoutSeconds
     * @return void
     */
    public function recordFailure(string $key, int $timeoutSeconds): void
    {
        $failureCountKey = self::CACHE_KEY_PREFIX . $key . ':failures';
        $stateKey = self::CACHE_KEY_PREFIX . $key . ':state';

        $failureCount = Cache::increment($failureCountKey);
        Cache::put(self::CACHE_KEY_PREFIX . $key . ':last_failure', time(), $timeoutSeconds);

        // If in half-open state, open circuit immediately on failure
        if (Cache::get($stateKey) === self::STATE_HALF_OPEN) {
            Cache::put($stateKey, self::STATE_OPEN, $timeoutSeconds);
        }
    }
}

