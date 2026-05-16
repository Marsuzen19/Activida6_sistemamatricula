<?php

use Illuminate\Support\Facades\Route;

// Controlador Web de Alumnos
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;

Route::get('/', function () {
    return view('welcome');
});

// Le asignamos el prefijo 'web.students' a los nombres de las rutas visuales
Route::resource('students', StudentController::class)->names('web.students');
Route::resource('courses', CourseController::class)->names('web.courses');
Route::resource('teachers', TeacherController::class)->names('web.teachers');