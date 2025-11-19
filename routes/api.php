<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;

Route::prefix('v1')->group(function () {
    Route::post('/payments', [PaymentController::class, 'store']);
    Route::get('/payments/{transactionId}', [PaymentController::class, 'show']);
    Route::post('/payments/webhook', [PaymentController::class, 'webhook']);
});
