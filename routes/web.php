<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/api/overview', [PaymentController::class, 'index']);
Route::post('/api/cars', [PaymentController::class, 'storeCar']);
Route::post('/api/payments', [PaymentController::class, 'pay']);
