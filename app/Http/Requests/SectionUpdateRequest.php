<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate updating a Section.
 */
class SectionUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var \App\Models\Section $section */
        $section = $this->route('section');

        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'order' => [
                'sometimes',
                'integer',
                'min:1',
                Rule::unique('sections', 'order')
                    ->where(fn ($q) => $q->where('lesson_id', $section->lesson_id))
                    ->ignore($section->id),
            ],
            'body'  => ['sometimes', 'string'],
        ];
    }
}
