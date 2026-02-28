<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\SetController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// A: Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // B: Course
    Route::get('/courses', [CourseController::class, 'index']);
    Route::post('/courses', [CourseController::class, 'store']);
    Route::get('/courses/{course_slug}', [CourseController::class, 'show']);
    Route::put('/courses/{course_slug}', [CourseController::class, 'update']);
    Route::delete('/courses/{course_slug}', [CourseController::class, 'destroy']);

    // C: Set
    Route::post('/courses/{course_slug}/sets', [SetController::class, 'store']);
    Route::delete('/courses/{course_slug}/sets/{set_id}', [SetController::class, 'destroy']);

    // D: Lesson
    Route::post('/lessons', [LessonController::class, 'store']);
    Route::delete('/lessons/{lesson_id}', [LessonController::class, 'destroy']);
    Route::post('/lessons/{lesson_id}/contents/{content_id}/check', [LessonController::class, 'checkAnswer']);
    Route::put('/lessons/{lesson_id}/complete', [LessonController::class, 'complete']);

    // E: User
    Route::post('/courses/{course_slug}/register', [UserController::class, 'registerCourse']);
    Route::get('/users/progress', [UserController::class, 'progress']);
});
