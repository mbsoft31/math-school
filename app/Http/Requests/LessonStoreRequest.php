<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate storing a Lesson.
 */
class LessonStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id'   => ['required', 'integer', 'exists:courses,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'order'       => [
                'required',
                'integer',
                'min:1',
                Rule::unique('lessons', 'order')
                    ->where(fn ($q) => $q->where('course_id', $this->input('course_id'))),
            ],
            'type'        => ['required', Rule::in(['video', 'pdf', 'markdown'])],
            'content_url' => ['nullable', 'url', 'required_unless:type,markdown'],
            'body'        => ['nullable', 'string', 'required_if:type,markdown'],
        ];
    }

    public function prepareForValidation(): void
    {
        // Normalize blank strings to null
        $this->merge([
            'content_url' => $this->input('content_url') ?: null,
            'body'        => $this->input('body') ?: null,
        ]);
    }
}
