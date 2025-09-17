<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('persons')->group(function () {
    Route::post('/', [\App\Http\Controllers\PersonsController::class, 'store']); // POST /persons
    Route::get('/', [\App\Http\Controllers\PersonsController::class, 'index']);  // GET /persons
//    Route::get('/{person}', [PersonsController::class, 'show']); // GET /persons/1
    Route::patch('/{person}', [\App\Http\Controllers\PersonsController::class, 'update']); // PUT /persons/1
//    Route::delete('/{person}', [PersonsController::class, 'destroy']); // DELETE /persons/1
});
