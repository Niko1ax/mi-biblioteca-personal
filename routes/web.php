<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ReadingGoalController;
use App\Http\Controllers\BookExportController;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/books/export', [BookExportController::class, 'download'])
        ->name('books.export');

    Route::resource('books', BookController::class);

    Route::resource('reading-goals', ReadingGoalController::class);
    
    Route::get('/activity', [ActivityLogController::class, 'index'])
    ->name('activity.index');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
