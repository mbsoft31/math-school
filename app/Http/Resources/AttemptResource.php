<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\CheckpointAttempt
 */
class AttemptResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'checkpoint_id'=> $this->checkpoint_id,
            'user_id'      => $this->user_id,
            'status'       => $this->status->value,
            'score'        => $this->score,
            'started_at'   => optional($this->started_at)?->toIso8601String(),
            'submitted_at' => optional($this->submitted_at)?->toIso8601String(),
/*            'answer'       => $this->whenLoaded('answer', fn () => [
                'answer_text' => $this->answer->answer_text,
                'answer_data' => $this->answer->answer_data,
            ]),*/

            'answer'        => [
                'answer_text' => $this->answer->answer_text ?? null,
                'answer_data' => $this->answer->answer_data ?? null,
            ],
        ];
    }
}
