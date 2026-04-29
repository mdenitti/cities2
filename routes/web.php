<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ->middleware('auth') protects the /cities route so only authenticated (logged-in) users can access it.

// If a guest visits /cities, Laravel's auth middleware intercepts the request, stores the intended URL (/cities) in the session, and redirects them to the login page (the route named 'login'). After a successful login, redirect()->intended('/') then sends them back to /cities.

Route::get('/cities', [CityController::class, 'index'])
    ->middleware('auth')
    ->name('cities.index');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
