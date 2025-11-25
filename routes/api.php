<?php

use App\Http\Controllers\BannedPokemonController;
use App\Http\Controllers\PokemonInfoController;
use Illuminate\Support\Facades\Route;

Route::prefix('banned')->middleware('verify.secret')->group(function () {
    Route::get('/', [BannedPokemonController::class, 'index']);
    Route::post('/', [BannedPokemonController::class, 'store']);
    Route::delete('/{name}', [BannedPokemonController::class, 'destroy']);
});

Route::prefix('info')->group(function () {
    Route::post('/', [PokemonInfoController::class, 'index']);
});

Route::prefix('custom')->middleware('verify.secret')->group(function () {
    Route::get('/', [\App\Http\Controllers\CustomPokemonController::class, 'index']);
    Route::post('/', [\App\Http\Controllers\CustomPokemonController::class, 'store']);
    Route::get('/{id}', [\App\Http\Controllers\CustomPokemonController::class, 'show']);
    Route::put('/{id}', [\App\Http\Controllers\CustomPokemonController::class, 'update']);
    Route::delete('/{id}', [\App\Http\Controllers\CustomPokemonController::class, 'destroy']);
});

