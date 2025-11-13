<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::middleware(['guest'])->group(function () {
    Route::get('/', function () {
        return view('api.account.sign_in');
    });
    Route::post('/sign_in', [UserController::class, 'sign_in'])->name('sign_in');
});



Route::get('/api/courses',[CourseController::class,'courses_index'])->name('courses_index');
Route::get('/api/courses/create', [CourseController::class,'create_course'])->name('create_course');
Route::post('/api/course',[CourseController::class,'course_store'])->name('course_store');
Route::get('/api/course/update/{id}',[CourseController::class,'course_update'])->name('course_update');
Route::post('/api/courses/updating',[CourseController::class,'course_updating'])->name('course_updating');
Route::get('/api/course/{id}',[CourseController::class, 'see_course'])->name('see_course');

Route::middleware('admin')->group(function () {
    Route::get('/api/categories',[CategoryController::class,'categories_index'])->name('categories_index');
    Route::get('/api/categories/create',[CategoryController::class,'create_category'])->name('category_create');
    Route::post('/api/category',[CategoryController::class,'category_store'])->name('category_store');

    Route::get('/api/teachers',[UserController::class, 'teachers_index'])->name('teachers_index');
    Route::get('/api/teachers/create',[UserController::class,'teacher_create'])->name('teacher_create');
    Route::post('/api/teacher',[UserController::class,'teacher_store'])->name('teacher_store');
});
