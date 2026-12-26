<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/profile', function () {
    return view('profile');
});
Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', function () {
    $name = request('name');
    return "Thank you, $name! Your message has been received.";
});
Route::get('/calculator', function () {
    return view('calculator');
});
