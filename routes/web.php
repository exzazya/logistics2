<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/auth-sign-up', function () {
    return view('auth-sign-up');
});

Route::get('/auth-normal-sign-in', function () {
    return view('auth-normal-sign-in');
});



