<?php

namespace App\Integrations\PokeApi\Exceptions;

class PokeApiServerException extends PokeApiException
{
    public function __construct(string $message = 'PokeAPI server error occurred.', int $statusCode = 500)
    {
        parent::__construct($message, $statusCode);
    }
}

