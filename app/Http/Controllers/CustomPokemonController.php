<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomPokemonRequest;
use App\Http\Requests\UpdateCustomPokemonRequest;
use App\Http\Resources\CustomPokemonResource;
use App\Services\CustomPokemonService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomPokemonController extends Controller
{
    public function __construct(
        private readonly CustomPokemonService $service
    ) {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->get('per_page', 15);
        $customPokemons = $this->service->getAll($perPage);
        
        return CustomPokemonResource::collection($customPokemons);
    }

    public function store(StoreCustomPokemonRequest $request): JsonResponse
    {
        $dto = $this->service->create($request->validated());
        
        return response()->json([
            'message' => 'Custom Pokemon created successfully.',
            'data' => $dto->toArray(),
        ], 201);
    }

    public function show(int $id): JsonResponse|CustomPokemonResource
    {
        $dto = $this->service->getById($id);
        
        if (!$dto) {
            return response()->json([
                'message' => 'Custom Pokemon not found.',
            ], 404);
        }
        
        return new CustomPokemonResource(
            \App\Models\CustomPokemon::find($id)
        );
    }

    public function update(UpdateCustomPokemonRequest $request, int $id): JsonResponse
    {
        $dto = $this->service->update($id, $request->validated());
        
        if (!$dto) {
            return response()->json([
                'message' => 'Custom Pokemon not found.',
            ], 404);
        }
        
        return response()->json([
            'message' => 'Custom Pokemon updated successfully.',
            'data' => $dto->toArray(),
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->service->delete($id);
        
        if (!$deleted) {
            return response()->json([
                'message' => 'Custom Pokemon not found.',
            ], 404);
        }
        
        return response()->json([
            'message' => 'Custom Pokemon deleted successfully.',
        ], 200);
    }
}

