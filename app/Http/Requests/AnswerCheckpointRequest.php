<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\CheckpointAttempt;
use Illuminate\Foundation\Http\FormRequest;

class AnswerCheckpointRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CheckpointAttempt $attempt */
        $attempt = $this->route('attempt');

        return auth()->check() && $attempt && $attempt->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [
            'answer_text' => ['nullable', 'string'],
            'answer_data' => ['nullable', 'array'],
        ];
    }
}
