<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Support\Facades\Route;

Route::apiResource('courses', CourseController::class);

Route::post('/enrollments', [EnrollmentController::class, 'store']);
Route::put('/enrollments/{enrollment}/approve', [EnrollmentController::class, 'approve']);
Route::put('/enrollments/{enrollment}/drop', [EnrollmentController::class, 'drop']);
