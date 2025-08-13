<?php

use App\Http\Controllers\Admin\{CourseController as AdminCourse, LessonController as AdminLesson, SectionController as AdminSection, CheckpointController as AdminCheckpoint};
use App\Http\Controllers\Api\{CourseController, LessonController, SectionController, CheckpointRunController};
use Illuminate\Support\Facades\Route;

/**
 * Public read-only
 */
Route::prefix('courses')->group(function (): void {
    Route::get('/', [CourseController::class, 'index']);
    Route::get('{course}', [CourseController::class, 'show']);
});

Route::prefix('lessons')->group(function (): void {
    Route::get('{lesson}', [LessonController::class, 'show']);
    Route::get('{lesson}/sections/{section}', [SectionController::class, 'show']);
});

/**
 * Authenticated (Sanctum)
 */
Route::middleware('auth:sanctum')->group(function (): void {
    // Admin CRUD
    Route::prefix('admin')->group(function (): void {
        Route::apiResource('courses', AdminCourse::class);
        Route::apiResource('lessons', AdminLesson::class);
        Route::apiResource('sections', AdminSection::class);
        Route::apiResource('checkpoints', AdminCheckpoint::class);
    });

    // Runtime checkpoint flow
    Route::post('lessons/{lesson}/checkpoints/{checkpoint}/start', [CheckpointRunController::class, 'start']);
    Route::patch('attempts/{attempt}/answer', [CheckpointRunController::class, 'answer']);
    Route::post('attempts/{attempt}/submit', [CheckpointRunController::class, 'submit']);
});
