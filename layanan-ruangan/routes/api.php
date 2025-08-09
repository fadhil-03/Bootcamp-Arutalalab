<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoomController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

 Route::apiResource('rooms', RoomController::class);
//Route::get('/rooms', [RoomController::class, 'index']); // tanpa middleware auth!
// Route::apiResource('rooms', RoomController::class);

Route::middleware('auth:sanctum')->group(function () {
    // Route::apiResource('rooms', RoomController::class);
    // Route::get('/rooms/{room}', [RoomController::class, 'show']);
    // Route::post('/rooms', [RoomController::class, 'store']);
    // Route::put('/rooms/{room}', [RoomController::class, 'update']);
    // Route::delete('/rooms/{room}', [RoomController::class, 'destroy']);
});
