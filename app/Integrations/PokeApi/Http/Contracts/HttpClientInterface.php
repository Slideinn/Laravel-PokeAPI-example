<?php

namespace App\Integrations\PokeApi\Http\Contracts;

use App\Integrations\PokeApi\Exceptions\PokeApiException;

interface HttpClientInterface
{
    /**
     * Make a GET request to the specified endpoint.
     *
     * @param string $endpoint
     * @param array $query
     * @return array
     * @throws PokeApiException
     */
    public function get(string $endpoint, array $query = []): array;
}

