<?php

namespace App\Integrations\PokeApi\Exceptions;

class PokeApiRateLimitException extends PokeApiException
{
    public function __construct(string $message = 'Rate limit exceeded for PokeAPI.')
    {
        parent::__construct($message, 429);
    }
}

