<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Course list resource (minimal lessons).
 *
 * @mixin \App\Models\Course
 */
class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'description'   => $this->description,
            'published_at'  => optional($this->published_at)?->toIso8601String(),
            'lessons_count' => $this->when(isset($this->lessons_count), $this->lessons_count),

            // Minimal lesson info if loaded
            'lessons'       => LessonSummaryResource::collection($this->whenLoaded('lessons')),
        ];
    }
}
