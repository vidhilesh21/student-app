<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'apiIndex']);
Route::post('/students', [StudentController::class, 'apiStore']);
