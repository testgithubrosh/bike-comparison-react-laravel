<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BikeController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/admin/bikes', [BikeController::class, 'adminIndex']);
Route::get('/admin/bikes/create', [BikeController::class, 'create']);
Route::post('/admin/bikes', [BikeController::class, 'store']);
Route::get('/admin/bikes/{id}/edit', [BikeController::class, 'edit']);
Route::post('/admin/bikes/{id}', [BikeController::class, 'update']);
Route::delete('/admin/bikes/{id}', [BikeController::class, 'destroy']);
// Route::get('/admin/bikes', [BikeController::class, 'adminIndex']);
