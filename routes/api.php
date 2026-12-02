<?php

use App\Http\Controllers\Api\MrChessApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    Route::get('/salud', [MrChessApiController::class, 'health']);

    Route::get('/{resource}', [MrChessApiController::class, 'index']);
    Route::get('/{resource}/{id}', [MrChessApiController::class, 'show'])->whereNumber('id');
    Route::post('/{resource}', [MrChessApiController::class, 'store']);
    Route::put('/{resource}/{id}', [MrChessApiController::class, 'update'])->whereNumber('id');
    Route::delete('/{resource}/{id}', [MrChessApiController::class, 'destroy'])->whereNumber('id');
});
