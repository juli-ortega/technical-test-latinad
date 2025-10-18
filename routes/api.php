<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return response()->json(["message" => "LatinAd API esta funcionando correctamente!"]);
});


Route::prefix('auth')->middleware('api')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        // Authentication routes
        Route::post('register', 'register')->name('auth.register');
        Route::post('login',    'login')   ->name('login');

        // Authenticated routes
        Route::middleware('auth:api')->group(function () {
            Route::post('logout',  'logout')  ->name('auth.logout');
            Route::post('me',      'me')      ->name('auth.me');
        });
    });
});
