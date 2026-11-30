<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoController;

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

// Protected Routes
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return redirect()->route('home');
    });

    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::resource('photos', PhotoController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});