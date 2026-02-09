<?php

use App\Http\Controllers\CharacterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/test', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'API is running',
    ]);
});


Route::Get('/characters', [CharacterController::class , 'index']);
Route::Get('/character/{id}', [CharacterController::class , 'show']);
