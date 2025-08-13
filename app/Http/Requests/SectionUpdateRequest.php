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

    /*public function rules(): array
    {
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
    }*/
    public function rules(): array
    {
        /** @var \App\Models\Section|null $section */
        $section = $this->route('section');
        $lessonId = $section?->lesson_id ?? (int) $this->input('lesson_id');

        $uniqueOrder = Rule::unique('sections')
            ->where(fn ($q) => $q->where('lesson_id', $lessonId));

        if ($section) {
            $uniqueOrder = $uniqueOrder->ignore($section->id);
        }

        return [
            'lesson_id'  => ['sometimes', 'integer', 'exists:lessons,id'],
            'title'      => ['sometimes', 'string', 'max:255'],
            'order'      => ['sometimes', 'integer', 'min:1', $uniqueOrder],
            'body'       => ['sometimes', 'string'],
        ];
    }
}
