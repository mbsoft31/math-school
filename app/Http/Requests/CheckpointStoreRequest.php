<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validate storing a Checkpoint.
 * NOTE: Schema is minimal; extend when fields are finalized.
 */
class CheckpointStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesson_id'   => ['required', 'integer', 'exists:lessons,id'],
            'question_id' => ['nullable', 'integer', 'exists:questions,id'],
        ];
    }
}
