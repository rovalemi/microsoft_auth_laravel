<?php

use App\Http\Controllers\Auth\LoginViaSocialiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/redirect/microsoft', [LoginViaSocialiteController::class, 'create'])
    ->where('provider', 'google|microsoft');

Route::get('auth/callback/microsoft', [LoginViaSocialiteController::class, 'store'])
    ->where('provider', 'google|microsoft');
