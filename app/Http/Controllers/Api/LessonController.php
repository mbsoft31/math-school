<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LessonResource;
use App\Models\Lesson;

/**
 * Public Lessons API.
 */
class LessonController extends Controller
{
    /**
     * Show a lesson (public)
     *
     * @group Public: Lessons
     * @apiResource App\Http\Resources\LessonResource
     * @apiResourceModel App\Models\Lesson
     */
    public function show(Lesson $lesson): LessonResource
    {
        $lesson->load([
            'course:id,title',
            'sections'    => fn ($q) => $q->select('id','lesson_id','title','order','body')->ordered(),
            'checkpoints' => fn ($q) => $q->select(
                'id','lesson_id','question_id','trigger_type','timecode_seconds','section_order','required','hint'
            ),
        ]);

        return new LessonResource($lesson);
    }
}
