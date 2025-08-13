<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseDetailResource;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * Public Courses API.
 */
class CourseController extends Controller
{
    /**
     * List courses (public)
     *
     * @group Public: Courses
     * @apiResourceCollection App\Http\Resources\CourseListResource
     * @apiResourceModel App\Models\Course paginate=15
     */
    public function index(): AnonymousResourceCollection
    {
        $courses = Course::query()
            ->with(['lessons' => fn ($q) => $q->select('id', 'course_id', 'title', 'order', 'type')->ordered()])
            ->withCount('lessons')
            ->latest('id')
            ->paginate(15);

        return CourseResource::collection($courses);
    }

    /**
     * Show a course (public)
     *
     * @group Public: Courses
     * @apiResource App\Http\Resources\CourseDetailResource
     * @apiResourceModel App\Models\Course
     */
    public function show(Course $course): CourseDetailResource
    {
        $course->load([
            'author:id,name',
            'lessons' => fn ($q) => $q->select('id', 'course_id', 'title', 'description', 'order', 'type', 'content_url')
                ->ordered(),
        ]);

        return new CourseDetailResource($course);
    }
}
