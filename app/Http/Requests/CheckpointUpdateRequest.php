<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validate updating a Checkpoint.
 */
class CheckpointUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'question_id' => ['sometimes', 'nullable', 'integer', 'exists:questions,id'],
        ];
    }
}
