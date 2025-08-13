<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SectionResource;
use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Http\Response;

/**
 * Public Sections API.
 */
class SectionController extends Controller
{
    /**
     * Show a section of a lesson (public)
     *
     * @group Public: Sections
     * @apiResource App\Http\Resources\SectionResource
     * @apiResourceModel App\Models\Section
     */
    public function show(Lesson $lesson, Section $section): SectionResource
    {
        abort_unless($section->lesson_id === $lesson->id, Response::HTTP_NOT_FOUND);

        $section->load([
            'lesson:id,title,course_id',
        ]);

        return new SectionResource($section);
    }
}
