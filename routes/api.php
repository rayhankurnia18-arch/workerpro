<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JaminanPaymentController;

Route::post('/midtrans/notification', [JaminanPaymentController::class, 'notification'])
    ->name('midtrans.notification');