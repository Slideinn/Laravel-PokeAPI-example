<?php

namespace App\Integrations\PokeApi\Config;

readonly class PokeApiConfig
{
    public function __construct(
        public string $baseUrl,
        public int $timeout,
        public int $retryTimes,
        public int $retryDelay,
        public int $circuitBreakerFailureThreshold,
        public int $circuitBreakerTimeout,
    ) {
    }

    /**
     * Create config from Laravel config array.
     *
     * @param array $config
     * @return self
     */
    public static function fromArray(array $config): self
    {
        return new self(
            baseUrl: $config['base_url'],
            timeout: $config['http']['timeout'],
            retryTimes: $config['http']['retry_times'],
            retryDelay: $config['http']['retry_delay'],
            circuitBreakerFailureThreshold: $config['circuit_breaker']['failure_threshold'],
            circuitBreakerTimeout: $config['circuit_breaker']['timeout'],
        );
    }
}

