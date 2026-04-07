<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('courses', CourseController::class);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('courses', CourseController::class);

// Nested route cho Lessons (quan trọng)
Route::prefix('courses/{course}')->group(function () {
    Route::get('/lessons', [LessonController::class, 'index'])->name('courses.lessons');
    Route::get('/lessons/create', [LessonController::class, 'create'])->name('lessons.create');
    Route::post('/lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('lessons.edit');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');
});

Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);

Route::get('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');

Route::get('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');

Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);