<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SongController;
use App\Http\Controllers\ComposerController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/')->group(function ()
{
    Route::get('songs', [SongController::class, 'readAll']);
    Route::get('songs/{id}', [SongController::class, 'readOne']);
    Route::post('songs', [SongContoller::class, 'create']);
    Route::put('songs/{id}', [SongController::class, 'update']);
    Route::delete('songs/{id}', [SongController::class, 'delete']);

    Route::get('composers', [ComposerController::class, 'readAll']);
    Route::get('composers/{id}', [ComposerController::class, 'readOne']);
    Route::post('composers', [ComposerController::class, 'create']);
    Route::put('composers/{id}', [ComposerController::class, 'update']);
    Route::delete('composers/{id}', [ComposerController::class, 'delete']);
});
