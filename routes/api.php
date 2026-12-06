<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;
use App\Http\Controllers\CantanteController;
use App\Http\Controllers\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/')->group(function ()
{
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    Route::get('songs', [SongController::class, 'readAll']);
    Route::get('songs/{id}', [SongController::class, 'readOne']);
    Route::post('songs', [SongController::class, 'create']);
    Route::put('songs/{id}', [SongController::class, 'update']);
    Route::delete('songs/{id}', [SongController::class, 'delete']);

    Route::get('singers', [CantanteController::class, 'readAll']);
    Route::get('singers/{id}', [CantanteController::class, 'readOne']);
    Route::post('singers', [CantanteController::class, 'create']);
    Route::put('singers/{id}', [CantanteController::class, 'update']);
    Route::delete('singers/{id}', [CantanteController::class, 'delete']);
});
