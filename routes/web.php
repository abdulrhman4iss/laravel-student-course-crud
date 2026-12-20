<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view("home");
});

// Students CRUD + Search
Route::get("/student", [StudentController::class, 'index'])->name("student");
Route::get("/student/add", [StudentController::class, 'create'])->name("student.create");
Route::post("/student/save", [StudentController::class, 'store'])->name("student.store");
Route::get("/student/{student}", [StudentController::class, 'edit'])->name("students.edit");
Route::put("/student/update/{student}", [StudentController::class, 'update'])->name("student.update");
Route::delete("/student/delete/{student}", [StudentController::class, 'destroy'])->name("student.delete");

// Courses CRUD + Search
Route::get("/course", [CourseController::class, 'index'])->name("course");
Route::get("/course/add", [CourseController::class, 'create'])->name("course.create");
Route::post("/course/save", [CourseController::class, 'store'])->name("course.store");
Route::get("/course/{course}", [CourseController::class, 'edit'])->name("courses.edit");
Route::put("/course/update/{course}", [CourseController::class, 'update'])->name("course.update");
Route::delete("/course/delete/{course}", [CourseController::class, 'destroy'])->name("course.delete");

// Enrollments: one student can enroll in multiple courses
Route::get("/enrollment", [EnrollmentController::class, 'index'])->name("enrollment");
Route::get("/enrollment/add", [EnrollmentController::class, 'create'])->name("enrollment.create");
Route::post("/enrollment/save", [EnrollmentController::class, 'store'])->name("enrollment.store");
Route::get("/enrollment/{enrollment}", [EnrollmentController::class, 'edit'])->name("enrollments.edit");
Route::put("/enrollment/update/{enrollment}", [EnrollmentController::class, 'update'])->name("enrollment.update");
Route::delete("/enrollment/delete/{enrollment}", [EnrollmentController::class, 'destroy'])->name("enrollment.delete");
