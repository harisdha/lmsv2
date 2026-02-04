<?php

use App\Http\Controllers\UserController;
use App\Http\Middleware\UserAuth;
use Illuminate\Support\Facades\Route;

Route::get('/login', [UserController::class, 'login'])->name('rLogin');
Route::post('/user_auth', [UserController::class, 'user_auth'])->name('rAuthUser');
Route::get('/logout', [UserController::class, 'logout'])->name('rLogout');
Route::get('/signup', [UserController::class, 'signup'])->name('rSignup');
Route::get('/forgot-pass', [UserController::class, 'forgot_pass'])->name('rForgotPass');


Route::group(['middleware' => UserAuth::class], function () {

    Route::get('/', [UserController::class, 'login'])->name('rLogin');

    Route::get('/', function () {
        return view('welcome');
    })->name('rHome');
});

