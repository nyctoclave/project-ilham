<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;   

Route::get('/', function () {
    return redirect('/books');
});

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/create', [BookController::class, 'create']);
Route::post('/book', [BookController::class, 'store']);
Route::delete('/book', [BookController::class, 'delete']);use App\Http\Controllers\AuthController;

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);