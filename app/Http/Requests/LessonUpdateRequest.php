<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate updating a Lesson.
 */
class LessonUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /*public function rules(): array
    {
        $lesson = $this->route('lesson');

        return [
            'title'       => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'order'       => [
                'sometimes',
                'integer',
                'min:1',
                Rule::unique('lessons', 'order')
                    ->where(fn ($q) => $q->where('course_id', $lesson->course_id))
                    ->ignore($lesson->id),
            ],
            'type'        => ['sometimes', Rule::in(['video', 'pdf', 'markdown'])],
            'content_url' => ['nullable', 'url'],
            'body'        => ['nullable', 'string'],
        ];
    }*/

    public function rules(): array
    {
        /** @var \App\Models\Lesson|null $lesson */
        $lesson = $this->route('lesson');
        $courseId = $lesson?->course_id ?? (int) $this->input('course_id');

        $uniqueOrder = Rule::unique('lessons')
            ->where(fn ($q) => $q->where('course_id', $courseId));

        if ($lesson) {
            $uniqueOrder = $uniqueOrder->ignore($lesson->id);
        }

        $type = $this->input('type', $lesson?->type?->value);

        return [
            'course_id'     => ['sometimes', 'integer', 'exists:courses,id'],
            'title'         => ['sometimes', 'string', 'max:255'],
            'description'   => ['nullable', 'string'],
            'order'         => ['sometimes', 'integer', 'min:1', $uniqueOrder],
            'type'          => ['sometimes', Rule::in(['video', 'pdf', 'markdown'])],
            'content_url'   => [
                Rule::requiredIf(fn () => $type !== 'markdown'),
                'nullable', 'string', 'max:2048',
            ],
            'body'          => [
                Rule::requiredIf(fn () => $type === 'markdown'),
                'nullable', 'string',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v): void {
            $type = $this->input('type') ?? optional($this->route('lesson'))->type?->value;

            if ($type === 'markdown') {
                if (is_null($this->input('body')) && is_null(optional($this->route('lesson'))->body)) {
                    $v->errors()->add('body', 'Body is required when type is markdown.');
                }
            } else {
                if (is_null($this->input('content_url')) && is_null(optional($this->route('lesson'))->content_url)) {
                    $v->errors()->add('content_url', 'Content URL is required when type is video or pdf.');
                }
            }
        });
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'content_url' => $this->input('content_url') ?: null,
            'body'        => $this->input('body') ?: null,
        ]);
    }
}
