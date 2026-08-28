<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Welcome landing page (Prompt choice between Log-in and Sign-up)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Student Portal Login & Logout Routes
Route::get('/login', [StudentController::class, 'showLoginForm'])->name('login');
Route::post('/login', [StudentController::class, 'login'])->name('login.submit');
Route::get('/logout', [StudentController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [StudentController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [StudentController::class, 'resetPassword'])->name('password.update');

// Student Registration and Management Routes
Route::resource('students', StudentController::class)->only([
    'index', 'create', 'store', 'show', 'edit', 'update'
]);

