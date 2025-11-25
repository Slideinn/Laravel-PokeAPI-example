<?php

namespace App\Integrations\PokeApi\Transformers\Contracts;

interface TransformerInterface
{
    /**
     * Transform raw API response to DTO.
     *
     * @param array $data
     * @return mixed
     */
    public function transform(array $data): mixed;
}

