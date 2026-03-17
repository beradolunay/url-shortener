<?php

use App\Http\Controllers\UrlController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Ana sayfa
Route::get('/', function () {
    return view('index');
})->name('home');

// Auth routes
Route::post('/login', [UserController::class, 'login_validate'])->name('login');
Route::post('/register', [UserController::class, 'register_validate'])->name('register');
Route::post('/forgot-password', [UserController::class, 'send_forgot'])->name('forgot');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// Google OAuth
Route::get('/auth/google', [UserController::class, 'redirectgoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [UserController::class, 'googlecallback'])->name('google.callback');

// Profil güncelleme
Route::put('/profile', [UserController::class, 'updateProfile'])->middleware('auth')->name('profile.update');

// URL kısaltma
Route::post('/shorten', [UrlController::class, 'shorten'])->name('url.shorten');

// Kısaltılan linkler sayfası
Route::get('/links', [UrlController::class, 'index'])->name('links');
Route::delete('/links/{url}', [UrlController::class, 'destroy'])->middleware('auth')->name('url.destroy');

// Kısa link yönlendirme (en sonda olmalı)
Route::get('/{code}', [UrlController::class, 'redirect'])->name('url.redirect');
