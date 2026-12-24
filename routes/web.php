<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication (Login / Logout)
|--------------------------------------------------------------------------
| Guests only see the login page. The /setup page creates the FIRST Admin
| account (chosen by the owner) and closes forever once a user exists.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/setup', [AuthController::class, 'showSetup'])->name('setup');
    Route::post('/setup', [AuthController::class, 'setup'])->name('setup.store');
});

/*
|--------------------------------------------------------------------------
| Authorization — three roles, different permissions
|--------------------------------------------------------------------------
| Admin   : full CRUD on Students / Courses / Enrollments + manage Users.
| Teacher : view everything; add/edit Students + Enrollments; Courses
|           view-only; no Delete anywhere.
| Viewer  : view only (lists + search), no add/edit/delete.
| Everything below needs Authentication (auth middleware).
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return view('home');
    })->name('home');

    // Students: list/search for every role
    Route::get('/student', [StudentController::class, 'index'])->name('student');
    // Add / edit: Admin + Teacher
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/student/add', [StudentController::class, 'create'])->name('student.create');
        Route::post('/student/save', [StudentController::class, 'store'])->name('student.store');
        Route::get('/student/{student}', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/student/update/{student}', [StudentController::class, 'update'])->name('student.update');
    });
    // Delete: Admin only
    Route::delete('/student/delete/{student}', [StudentController::class, 'destroy'])
        ->middleware('role:admin')->name('student.delete');

    // Courses: list/search for every role; add/edit/delete Admin only
    Route::get('/course', [CourseController::class, 'index'])->name('course');
    Route::middleware('role:admin')->group(function () {
        Route::get('/course/add', [CourseController::class, 'create'])->name('course.create');
        Route::post('/course/save', [CourseController::class, 'store'])->name('course.store');
        Route::get('/course/{course}', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/course/update/{course}', [CourseController::class, 'update'])->name('course.update');
        Route::delete('/course/delete/{course}', [CourseController::class, 'destroy'])->name('course.delete');
    });

    // Enrollments: list/search for every role
    Route::get('/enrollment', [EnrollmentController::class, 'index'])->name('enrollment');
    // Add / edit: Admin + Teacher
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/enrollment/add', [EnrollmentController::class, 'create'])->name('enrollment.create');
        Route::post('/enrollment/save', [EnrollmentController::class, 'store'])->name('enrollment.store');
        Route::get('/enrollment/{enrollment}', [EnrollmentController::class, 'edit'])->name('enrollments.edit');
        Route::put('/enrollment/update/{enrollment}', [EnrollmentController::class, 'update'])->name('enrollment.update');
    });
    // Delete: Admin only
    Route::delete('/enrollment/delete/{enrollment}', [EnrollmentController::class, 'destroy'])
        ->middleware('role:admin')->name('enrollment.delete');

    // Users management: Admin only — he creates the 3 users himself here.
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/add', [UserController::class, 'create'])->name('users.create');
        Route::post('/users/save', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/update/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/delete/{user}', [UserController::class, 'destroy'])->name('users.delete');
    });
});
