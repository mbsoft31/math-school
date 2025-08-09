<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseStoreRequest;
use App\Http\Requests\CourseUpdateRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * Admin Course CRUD controller.
 */
class CourseController extends Controller
{
    public function __construct()
    {
        // $this->authorizeResource(Course::class, 'course');
    }

    /**
     * Display a listing of the courses.
     */
    public function index(): JsonResponse
    {
        $courses = Course::query()
            ->withCount('lessons')
            ->latest('id')
            ->paginate(20);

        return response()->json($courses);
    }

    /**
     * Store a newly created course.
     */
    public function store(CourseStoreRequest $request): JsonResponse
    {
        $course = Course::create($request->validated());

        return response()->json($course, ResponseAlias::HTTP_CREATED);
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course): JsonResponse
    {
        $course->load(['lessons' => fn ($q) => $q->ordered()->select('id', 'course_id', 'title', 'order', 'type')]);

        return response()->json($course);
    }

    /**
     * Update the specified course.
     */
    public function update(CourseUpdateRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        return response()->json($course);
    }

    /**
     * Remove the specified course.
     */
    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return response()->json(null, ResponseAlias::HTTP_NO_CONTENT);
    }
}
