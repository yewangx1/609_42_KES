<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return view('hello', [ 'group' => '60942KES']);
});

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::get('/logout', [LoginController::class, 'logout']);
Route::post('/auth', [LoginController::class, 'authenticate']);

Route::get('/error', function () {
    return view('error', ['message' => session('message')]);
});

Route::get('/users', [UserController::class, 'index'])->middleware('auth');
Route::get('/user/{id}', [UserController::class, 'show'])->middleware('auth');
Route::get('/card/{id}', [CardController::class, 'show'])->middleware('auth');

Route::get('/accounts', [AccountController::class, 'index'])->middleware('auth');
Route::get('/account/create', [AccountController::class, 'create'])->middleware('auth');
Route::post('/account', [AccountController::class, 'store'])->middleware('auth');
Route::get('/account/edit/{id}', [AccountController::class, 'edit'])->middleware('auth');
Route::post('/account/update/{id}', [AccountController::class, 'update'])->middleware('auth');
Route::get('/account/destroy/{id}', [AccountController::class, 'destroy'])->middleware('auth');
Route::get('/account/{id}', [AccountController::class, 'show'])->middleware('auth');
Route::get('/my-card', [CardController::class, 'myCard'])->middleware('auth');