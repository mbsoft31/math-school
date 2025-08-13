<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Lightweight lesson representation for course endpoints.
 *
 * @mixin \App\Models\Lesson
 */
class LessonSummaryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'course_id'  => $this->course_id,
            'title'      => $this->title,
            //'description'=> $this->when(isset($this->description), $this->description),
            'description' => $this->description ?? null, // <-- include this
            'order'      => $this->order,
            'type'       => is_string($this->type) ? $this->type : $this->type->value,
            'content_url'=> $this->when(isset($this->content_url), $this->content_url),
        ];
    }
}
