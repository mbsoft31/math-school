<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectionStoreRequest;
use App\Http\Requests\SectionUpdateRequest;
use App\Models\Section;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * Admin Section CRUD controller.
 */
class SectionController extends Controller
{
    public function __construct()
    {
        // $this->authorizeResource(Section::class, 'section');
    }

    /**
     * Display a listing of sections.
     */
    public function index(): JsonResponse
    {
        $sections = Section::query()
            ->with('lesson:id,title,course_id')
            ->ordered()
            ->paginate(20);

        return response()->json($sections);
    }

    /** @group Admin: Sections @authenticated
     * @response 201 {}
     */
    public function store(SectionStoreRequest $request): JsonResponse
    {
        $section = Section::create($request->validated());

        return response()->json(
            $section->load('lesson:id,title,course_id'),
            ResponseAlias::HTTP_CREATED
        );
    }

    /** @group Admin: Sections @authenticated
     * @apiResource App\Http\Resources\SectionResource
     * @apiResourceModel App\Models\Section
     */
    public function show(Section $section): JsonResponse
    {
        $section->load('lesson:id,title,course_id');

        return response()->json($section);
    }

    /** @group Admin: Sections @authenticated
     * @response 201 {}
     */
    public function update(SectionUpdateRequest $request, Section $section): JsonResponse
    {
        $section->update($request->validated());

        return response()->json($section->fresh()->load('lesson:id,title,course_id'));
    }

    /** @group Admin: Sections @authenticated
     * @response 204
     */
    public function destroy(Section $section): JsonResponse
    {
        $section->delete();

        return response()->json(null, ResponseAlias::HTTP_NO_CONTENT);
    }
}
