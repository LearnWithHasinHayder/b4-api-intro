<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GreetingsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/greet', [GreetingsController::class, 'sayHello']);