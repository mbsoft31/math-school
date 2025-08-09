<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate storing a Section.
 */
class SectionStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lesson_id' => ['required', 'integer', 'exists:lessons,id'],
            'title'     => ['required', 'string', 'max:255'],
            'order'     => [
                'required',
                'integer',
                'min:1',
                Rule::unique('sections', 'order')
                    ->where(fn ($q) => $q->where('lesson_id', $this->input('lesson_id'))),
            ],
            'body'      => ['required', 'string'],
        ];
    }
}
