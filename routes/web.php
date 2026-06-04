<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('customer_view.home');
});

Route::get('/settings', function () {
    return view('customer_view.settings');
});

Route::get('/admin', function () {
    return view('admin_view.dashboard');
});

Route::get('/categories', function () {
    return view('customer_view.categories');
});

Route::get('/auth', function () {
    return view('customer_view.auth');
});

Route::get('/account', function () {
    return view('customer_view.account');
});

Route::get('/support', function () {
    return view('customer_view.support');
});

Route::get('/wishlist', function () {
    return view('customer_view.wishlist');
});

Route::get('/library', function () {
    return view('customer_view.library');
});
