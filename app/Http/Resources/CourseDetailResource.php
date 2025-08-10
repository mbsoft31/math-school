<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Course detail resource (ordered lessons).
 *
 * @mixin \App\Models\Course
 */
class CourseDetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'description'  => $this->description,
            'published_at' => optional($this->published_at)?->toIso8601String(),
            'author'       => $this->whenLoaded('author', fn () => [
                'id'   => $this->author->id,
                'name' => $this->author->name,
            ]),
            'lessons'      => LessonSummaryResource::collection($this->whenLoaded('lessons')),
        ];
    }
}
