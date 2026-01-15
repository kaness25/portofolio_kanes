<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('kanes');
});

Route::get('/gallery', function () {
    return view('home');
});