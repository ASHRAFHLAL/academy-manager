<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    StudentController,
    TeacherController,
    CourseController,
    StudentProfileController
};


Route::get('/', function () {
    return view('welcome');
});


Route::resource('students', StudentController::class);


Route::resource('teachers', TeacherController::class);


Route::resource('courses', CourseController::class);


Route::get('student_profiles', [StudentProfileController::class, 'index'])->name('student_profiles.index');



