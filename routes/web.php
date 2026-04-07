<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\DashboardController;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Top-level lesson create/store for selecting course first
Route::get('lessons/create', [LessonController::class, 'createGlobal'])->name('lessons.create');
Route::post('lessons', [LessonController::class, 'storeGlobal'])->name('lessons.store');
// Global lessons index: choose course then view its lessons
Route::get('lessons', [LessonController::class, 'indexGlobal'])->name('lessons.index');

Route::resource('courses', CourseController::class);

// Nested route cho Lessons (quan trọng)
Route::prefix('courses/{course}')->group(function () {
    Route::get('/lessons', [LessonController::class, 'index'])->name('courses.lessons');
    Route::get('/lessons/create', [LessonController::class, 'create'])->name('courses.lessons.create');
    Route::post('/lessons', [LessonController::class, 'store'])->name('courses.lessons.store');
    Route::get('/lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('courses.lessons.edit');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('courses.lessons.update');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('courses.lessons.destroy');
});

Route::resource('enrollments', EnrollmentController::class)->only(['index', 'create', 'store']);

Route::get('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');