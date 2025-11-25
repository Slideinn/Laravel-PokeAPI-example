<?php

namespace App\Http\Controllers;

use App\Http\Requests\FetchPokemonInfoRequest;
use App\Http\Resources\PokemonInfoResource;
use App\Services\Contracts\PokemonInfoServiceInterface;
use Illuminate\Http\JsonResponse;

class PokemonInfoController extends Controller
{
    public function __construct(
        private readonly PokemonInfoServiceInterface $service
    ) {
    }

    public function index(FetchPokemonInfoRequest $request): JsonResponse
    {
        $dto = $this->service->getPokemonInfo($request->validated()['names']);
        
        return response()->json($dto->toArray(), 200);
    }
}

