<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Checkpoint
 */
class CheckpointResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'lesson_id'        => $this->lesson_id,
            'question_id'      => $this->question_id,
            'trigger_type'     => $this->trigger_type?->value,
            'timecode_seconds' => $this->timecode_seconds,
            'section_order'    => $this->section_order,
            'required'         => $this->required,
            'hint'             => $this->hint,
        ];
    }
}
