<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentScoreController;
use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('dashboard', [DashboardController::class, 'index']);

// Students (search route MUST be before the {student} routes)
Route::get('students/search/{keyword}', [StudentController::class, 'search']);
Route::apiResource('students', StudentController::class);

// Subjects
Route::apiResource('subjects', SubjectController::class)->only(['index', 'store', 'update', 'destroy']);

// Student scores
Route::get('student-scores/{studentId}', [StudentScoreController::class, 'index']);
Route::post('student-scores', [StudentScoreController::class, 'store']);
Route::put('student-scores/{id}', [StudentScoreController::class, 'update']);
Route::delete('student-scores/{id}', [StudentScoreController::class, 'destroy']);
