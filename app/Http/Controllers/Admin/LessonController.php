<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LessonStoreRequest;
use App\Http\Requests\LessonUpdateRequest;
use App\Models\Lesson;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * Admin Lesson CRUD controller.
 */
class LessonController extends Controller
{
    public function __construct()
    {
        // $this->authorizeResource(Lesson::class, 'lesson');
    }

    /**
     * Display a listing of lessons.
     */
    public function index(): JsonResponse
    {
        $lessons = Lesson::query()
            ->with('course:id,title')
            ->withCount(['sections', 'checkpoints'])
            ->ordered()
            ->paginate(20);

        return response()->json($lessons);
    }

    /** @group Admin: Lessons @authenticated
     * @response 201 {}
     */
    public function store(LessonStoreRequest $request): JsonResponse
    {
        $data = $request->validated();

        // Enforce invariants:
        if ($data['type'] === 'markdown') {
            $data['content_url'] = null;
        } else {
            $data['body'] = null;
        }

        $lesson = Lesson::create($data);

        return response()->json($lesson->load('course:id,title'), ResponseAlias::HTTP_CREATED);
    }

    /** @group Admin: Lessons @authenticated
     * @apiResource App\Http\Resources\LessonResource
     * @apiResourceModel App\Models\Lesson
     */
    public function show(Lesson $lesson): JsonResponse
    {
        $lesson->load([
            'course:id,title',
            'sections'    => fn ($q) => $q->ordered(),
            'checkpoints',
        ]);

        return response()->json($lesson);
    }

    /** @group Admin: Lessons @authenticated
     * @response 200 {}
     */
    public function update(LessonUpdateRequest $request, Lesson $lesson): JsonResponse
    {
        $data = $request->validated();

        // Enforce invariants if type provided OR existing type governs:
        $type = $data['type'] ?? $lesson->type->value;

        if ($type === 'markdown') {
            // Keep only body
            $data['content_url'] = null;
        } else {
            // Keep only content_url
            $data['body'] = null;
        }

        $lesson->update($data);

        return response()->json($lesson->fresh()->load('course:id,title'));
    }

    /** @group Admin: Lessons @authenticated
     * @response 200 {}
     */
    public function destroy(Lesson $lesson): JsonResponse
    {
        $lesson->delete();

        return response()->json(null, ResponseAlias::HTTP_NO_CONTENT);
    }
}
