<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\TaskController;
use  App\Http\Controllers\ProductController;
use  App\Http\Controllers\OrderController;
use  App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('tasks', TaskController::class);
Route::resource('products', ProductController::class);
Route::resource('orders', OrderController::class);
Route::resource('users', UserController::class);