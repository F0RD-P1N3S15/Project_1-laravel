<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/* The starting page when the site first opens (Because of the '/') */
Route::get('/', function () {
    return view('enter');
});

/* The register */
Route::post('/register', [UserController::class, 'register']);
