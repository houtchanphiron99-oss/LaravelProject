<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/student_information', [StudentController::class, 'fnStudent']);

Route::get('/student-form', [StudentController::class, 'fnShowstudentform']);

Route::post('/student-form', [StudentController::class, 'fnCreateStudent']);