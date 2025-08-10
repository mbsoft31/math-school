<?php

use App\Http\Controllers\Api\CourseController as ApiCourseController;
use App\Http\Controllers\Api\LessonController as ApiLessonController;
use App\Http\Controllers\Api\SectionController as ApiSectionController;
use Illuminate\Support\Facades\Route;

Route::prefix('courses')->group(function (): void {
    Route::get('/', [ApiCourseController::class, 'index']);          // /api/courses
    Route::get('{course}', [ApiCourseController::class, 'show']);    // /api/courses/{course}
});

Route::prefix('lessons')->group(function (): void {
    Route::get('{lesson}', [ApiLessonController::class, 'show']);    // /api/lessons/{lesson}

    // Optional nested section show with parent-child guard
    Route::get('{lesson}/sections/{section}', [ApiSectionController::class, 'show']);
});
