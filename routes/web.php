<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('index'))->name('home');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'index'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

/*
|--------------------------------------------------------------------------
| PROFILE (LOGIN REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');  // Diubah dari POST ke PUT
});

/*
|--------------------------------------------------------------------------
| PAGES
|--------------------------------------------------------------------------
*/
Route::get('/menu', fn () => view('menu'))->name('menu');

Route::get('/cart', fn () => view('cart'))
    ->middleware('auth')
    ->name('cart');

Route::get('/order', fn () => view('order'))
    ->middleware('auth')
    ->name('order');

Route::get('/aboutus', fn () => view('aboutus'))->name('aboutus');
Route::get('/contactus', fn () => view('contactus'))->name('contactus');
Route::get('/download', fn () => view('downloadapp'))->name('download');
