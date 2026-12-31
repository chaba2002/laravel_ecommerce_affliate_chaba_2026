<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PublicProductController;


Route::middleware(['portfolio.token', 'throttle:60,1'])
    ->prefix('public')
    ->group(function () {
        Route::get('/products', [PublicProductController::class, 'index']);
    });