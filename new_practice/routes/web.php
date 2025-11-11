<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('api.teachers.teachers_index');
});

Route::get('/api/teachers',[UserController::class, 'teachers_index'])->name('teachers_index');
Route::get('/api/teachers/create',[UserController::class,'teacher_create'])->name('teacher_create');
Route::post('/api/teacher',[UserController::class,'teacher_store'])->name('teacher_store');

Route::get('/api/courses',[CourseController::class,'courses_index'])->name('courses_index');

Route::get('/api/categories',[CategoryController::class,'categories_index'])->name('categories_index');
