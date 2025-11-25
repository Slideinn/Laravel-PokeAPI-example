<?php

namespace App\Integrations\PokeApi\Exceptions;

use Exception;

class PokeApiException extends Exception
{
    public function __construct(
        string $message = 'An error occurred while communicating with PokeAPI.',
        int $code = 0,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}

