<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriberController;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

Route::get('/subscribers', [SubscriberController::class, 'index'])
    ->middleware('role:SubscriberApiViewer');

Route::post('/subscribers', [SubscriberController::class, 'store'])
    ->middleware('role:SubscriberApiWriter');