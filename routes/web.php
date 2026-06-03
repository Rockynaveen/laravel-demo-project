<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontendcontroller;
use App\Http\Controllers\Backendcontroller;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\AdminController;

Route::get('/', [Frontendcontroller::class, 'home'])->name('home');

Route::get('/vendors', [Frontendcontroller::class, 'vendors'])->name('vendors');

Route::get('/blogs', [Frontendcontroller::class, 'blogs'])->name('blogs');

Route::get('/realwedding', [Frontendcontroller::class, 'realwedding'])->name('realwedding');

Route::get('/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');