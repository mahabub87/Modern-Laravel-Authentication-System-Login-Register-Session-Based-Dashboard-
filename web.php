<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Home redirect
Route::get('/', function () {
    return redirect('/login');
});

// Register page
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerUser'])->name('register.user');

// Login page
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginUser'])->name('login.user');

// Dashboard
Route::get('/dashboard', function () {
    if(!Session::has('loginId')){
        return redirect('login')->with('fail', 'You must login first');
    }
    return view('dashboard');
})->name('dashboard');


// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
