<?php

use App\Http\Middleware\AdminSwaggerAccess;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});