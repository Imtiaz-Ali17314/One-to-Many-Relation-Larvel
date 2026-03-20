<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;

Route::resource('student' , StudentController::class);
Route::resource('book' , BookController::class);