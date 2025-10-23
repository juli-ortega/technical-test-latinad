<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DisplayController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return response()->json(["message" => "LatinAd API esta funcionando correctamente!"]);
});


Route::prefix('auth')->middleware('api')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        // Authentication routes
        Route::post('register', 'register')->name('auth.register');
        Route::post('login', 'login')->name('login');

        // Authenticated routes
        Route::middleware('auth:api')->group(function () {
            Route::post('logout', 'logout')->name('auth.logout');
            Route::post('me', 'me')->name('auth.me');
        });
    });
});

Route::prefix('displays')->middleware(['api', 'auth:api'])->group(function () {
    Route::controller(DisplayController::class)->group(function () {
        Route::get('/', 'index')->name('displays.index');
        Route::post('/', 'store')->name('displays.store');
        Route::get('/{display}', 'show')->name('displays.show');
        Route::put('/{display}', 'update')->name('displays.update');
        Route::delete('/{display}', 'destroy')->name('displays.destroy');
    });
});

Route::prefix('exports/displays')->middleware(['api', 'auth:api'])->group(function () {
    Route::controller(ExportController::class)->group(function () {
        Route::post('/', 'solicit')
            ->middleware('throttle:5,60,exports-solicit')
            ->name('exports.solicit');
        Route::get('/{export}', 'consult')->name('exports.consult');

        Route::get('/{export}/download', 'download')
            ->name('exports.download')
            ->middleware('signed');
    });
});
