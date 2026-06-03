<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('customer_view.home');
});

Route::get('/settings', function () {
    return view('customer_view.settings');
});

Route::get('/categories', function () {
    return view('customer_view.categories');
});
