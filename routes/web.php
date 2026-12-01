<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', [TestController::class, 'home'])
    ->name('home');

Route::get('/about', [TestController::class, 'about'])
    ->name('about');

Route::get('/contactus', [TestController::class, 'contactus'])
    ->name('contactus');

Route::get('/login', [TestController::class, 'login'])
    ->name('login');


    