<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WeatherController;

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
Route::middleware('auth')->group(function () {
Route::get('/students/export', [\App\Http\Controllers\StudentController::class, 'export'])->name('students.export');    Route::resource('students', \App\Http\Controllers\StudentController::class);
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/weather', [WeatherController::class, 'index']);