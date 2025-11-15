<?php

use App\Http\Controllers\userController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('login');
});
Route::get('/signIn', function () {
    return view('signIn');
});
Route::post('/signIn', [userController::class, 'store'])->name('sign.store');
Route::post('/login', [userController::class, 'check'])->name('login.store');
