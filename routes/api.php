<?php

use App\Http\Controllers\Api\CallbackController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('payments')->group(function () {
    Route::get('/', [PaymentController::class, 'index']);
    Route::post('/', [PaymentController::class, 'store']);
    Route::get('/{payment}', [PaymentController::class, 'show']);
});

Route::post('/callbacks/{provider}', [CallbackController::class, 'handle']);
