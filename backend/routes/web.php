<?php

use App\Http\Controllers\BookWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/books', [BookWebController::class, 'index']);
