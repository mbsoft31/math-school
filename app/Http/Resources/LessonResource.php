<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Lesson detail resource (sections & checkpoints).
 *
 * @mixin \App\Models\Lesson
 */
class LessonResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'course'      => $this->whenLoaded('course', fn () => [
                'id'    => $this->course->id,
                'title' => $this->course->title,
            ]),
            'title'       => $this->title,
            'description' => $this->description,
            'order'       => $this->order,
            'type'        => is_string($this->type) ? $this->type : $this->type->value,
            'content_url' => $this->content_url,
            'body'        => $this->body,

            'sections'    => SectionResource::collection($this->whenLoaded('sections')),
            'checkpoints' => CheckpointResource::collection($this->whenLoaded('checkpoints')),
        ];
    }
}
