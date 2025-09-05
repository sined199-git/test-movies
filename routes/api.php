<?php

use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\MovieController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function(){
    echo "elo";
});

Route::apiResource('genres', GenreController::class);
Route::apiResource('movies', MovieController::class);
Route::post('/movies/{movie}/publish', [MovieController::class, 'publish']);