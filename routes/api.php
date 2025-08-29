<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureTokenIsValid;
use App\Http\Controllers\Api\ReviewController;


Route::get('/reviews', [ReviewController::class, 'index']);
Route::get('/{type}/{id}/reviews', [ReviewController::class, 'listForContent']);

Route::middleware([EnsureTokenIsValid::class])->group(function () {
    Route::post('/{type}/{id}/reviews', [ReviewController::class, 'store']);

    Route::put('/reviews/{id}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
});
