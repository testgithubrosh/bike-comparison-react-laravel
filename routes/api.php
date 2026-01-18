<?php

use App\Http\Controllers\BikeController;

Route::get('/bikes', [BikeController::class, 'index']);
Route::post('/bikes', [BikeController::class, 'store']);
Route::get('/bikes/{id}', [BikeController::class, 'show']);
Route::put('/bikes/{id}', [BikeController::class, 'update']);
Route::delete('/bikes/{id}', [BikeController::class, 'destroy']);
