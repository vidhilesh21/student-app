<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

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

Route::resource('todos', TodoController::class);
Route::post('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
Route::resource('students', \App\Http\Controllers\StudentController::class);
