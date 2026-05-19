<?php

use App\Http\Controllers\DashbosrdController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashbosrdController::class, 'index'])->name('dashboard');
