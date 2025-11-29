<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PersonController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('people')->group(function () {
    // Get recommended people
    Route::get('/recommended', [PersonController::class, 'recommended']);
    
    // Like a person
    Route::post('/like', [PersonController::class, 'like']);
    
    // Dislike a person
    Route::post('/dislike', [PersonController::class, 'dislike']);
    
    // Get liked people list
    Route::get('/liked', [PersonController::class, 'liked']);
});