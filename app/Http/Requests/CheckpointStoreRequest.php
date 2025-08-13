<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate storing a Checkpoint (with trigger metadata).
 */
class CheckpointStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $trigger = $this->input('trigger_type');

        $sectionUnique = Rule::unique('checkpoints')
            ->where(fn ($q) => $q
                ->where('lesson_id', $this->input('lesson_id'))
                ->where('trigger_type', 'section')
                ->where('section_order', $this->input('section_order'))
            );

        return [
            'lesson_id'        => ['required', 'integer', 'exists:lessons,id'],
            'question_id'      => ['nullable', 'integer', 'exists:questions,id'],
            'trigger_type'     => ['required', Rule::in(['time', 'section'])],
            'timecode_seconds' => [
                'nullable',
                'integer',
                'min:0',
                Rule::requiredIf(fn () => $trigger === 'time'),
            ],
            'section_order'    => [
                'nullable',
                'integer',
                'min:1',
                Rule::requiredIf(fn () => $trigger === 'section'),
                // apply uniqueness only when section-triggered
                Rule::when($trigger === 'section', $sectionUnique),
            ],
            'required'         => ['sometimes', 'boolean'],
            'hint'             => ['nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'required' => filter_var($this->input('required', true), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? true,
        ]);
    }
}
