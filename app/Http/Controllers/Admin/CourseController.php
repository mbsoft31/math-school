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
     * List courses (admin)
     * @group Admin: Courses
     * @authenticated
     * @apiResourceCollection App\Http\Resources\CourseListResource
     * @apiResourceModel App\Models\Course paginate=15
     */
    public function index(): JsonResponse
    {
        $courses = Course::query()
            ->withCount('lessons')
            ->latest('id')
            ->paginate(20);

        return response()->json($courses);
    }

    /** @group Admin: Courses @authenticated
     * @response 201 {}
     */
    public function store(CourseStoreRequest $request): JsonResponse
    {
        $course = Course::create($request->validated());

        return response()->json($course, ResponseAlias::HTTP_CREATED);
    }

    /** @group Admin: Courses @authenticated
     * @apiResource App\Http\Resources\CourseDetailResource
     * @apiResourceModel App\Models\Course
     */
    public function show(Course $course): JsonResponse
    {
        $course->load(['lessons' => fn ($q) => $q->ordered()->select('id', 'course_id', 'title', 'order', 'type')]);

        return response()->json($course);
    }

    /** @group Admin: Courses @authenticated
     * @response 200 {}
     */
    public function update(CourseUpdateRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        return response()->json($course);
    }

    /** @group Admin: Courses @authenticated
     * @response 204
     */
    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return response()->json(null, ResponseAlias::HTTP_NO_CONTENT);
    }
}
