<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Checkpoint resource (minimal until schema is finalized).
 *
 * @mixin \App\Models\Checkpoint
 */
class CheckpointResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'lesson_id'   => $this->lesson_id,
            'question_id' => $this->question_id,
        ];
    }
}
