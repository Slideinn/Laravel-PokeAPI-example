<?php

namespace App\Exceptions;

use Exception;

class InvalidSecretKeyException extends Exception
{
    public function __construct(string $message = 'Invalid secret key provided.')
    {
        parent::__construct($message, 401);
    }
}

