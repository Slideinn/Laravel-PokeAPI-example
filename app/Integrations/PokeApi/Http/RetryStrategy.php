<?php

namespace App\Integrations\PokeApi\Http;

use App\Integrations\PokeApi\Exceptions\PokeApiException;
use App\Integrations\PokeApi\Exceptions\PokeApiServerException;
use Illuminate\Support\Facades\Log;

class RetryStrategy
{
    /**
     * Execute a callable with retry logic using exponential backoff.
     *
     * @param callable $callback
     * @param int $maxRetries
     * @param int $baseDelayMs
     * @return mixed
     * @throws PokeApiException
     */
    public function executeWithRetry(callable $callback, int $maxRetries = 3, int $baseDelayMs = 1000): mixed
    {
        $attempt = 0;
        $lastException = null;

        while ($attempt <= $maxRetries) {
            try {
                return $callback();
            } catch (PokeApiServerException $e) {
                $lastException = $e;
                $attempt++;

                if ($attempt > $maxRetries) {
                    Log::warning('PokeAPI request failed after retries', [
                        'attempts' => $attempt,
                        'error' => $e->getMessage(),
                    ]);
                    throw $e;
                }

                // Exponential backoff with jitter
                $delay = $baseDelayMs * (2 ** ($attempt - 1)) + rand(0, 1000);
                usleep($delay * 1000); // Convert to microseconds

                Log::info('Retrying PokeAPI request', [
                    'attempt' => $attempt,
                    'delay_ms' => $delay,
                ]);
            } catch (PokeApiException $e) {
                // Don't retry on client errors (4xx)
                throw $e;
            }
        }

        throw $lastException ?? new PokeApiServerException('Request failed after retries.');
    }
}

