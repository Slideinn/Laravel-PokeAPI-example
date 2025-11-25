<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBannedPokemonRequest;
use App\Http\Resources\BannedPokemonResource;
use App\Services\BannedPokemonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BannedPokemonController extends Controller
{
    public function __construct(
        private readonly BannedPokemonService $service
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->get('per_page', 15);
        $bannedPokemons = $this->service->getAll($perPage);
        
        return BannedPokemonResource::collection($bannedPokemons);
    }

    public function store(StoreBannedPokemonRequest $request): JsonResponse
    {
        $dto = $this->service->create($request->validated());
        
        return response()->json([
            'message' => 'Pokemon has been added to the banned list.',
            'data' => $dto->toArray(),
        ], 201);
    }

    public function destroy(string $name): JsonResponse
    {
        $deleted = $this->service->deleteByName($name);
        
        if (!$deleted) {
            return response()->json([
                'message' => 'Pokemon not found in banned list.',
            ], 404);
        }
        
        return response()->json([
            'message' => 'Pokemon has been removed from the banned list.',
        ], 200);
    }
}

