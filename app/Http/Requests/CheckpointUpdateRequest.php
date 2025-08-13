<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate updating a Checkpoint (with trigger metadata).
 */
class CheckpointUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /*public function rules(): array
    {
        $checkpoint = $this->route('checkpoint');
        $trigger = $this->input('trigger_type', $checkpoint?->trigger_type?->value);

        $sectionUnique = Rule::unique('checkpoints')
            ->where(fn ($q) => $q
                ->where('lesson_id', $checkpoint->lesson_id)
                ->where('trigger_type', 'section')
                ->where('section_order', $this->input('section_order'))
            )
            ->ignore($checkpoint->id);

        return [
            'question_id'      => ['sometimes', 'nullable', 'integer', 'exists:questions,id'],
            'trigger_type'     => ['sometimes', Rule::in(['time', 'section'])],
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
                Rule::when($trigger === 'section', $sectionUnique),
            ],
            'required'         => ['sometimes', 'boolean'],
            'hint'             => ['sometimes', 'nullable', 'string'],
        ];
    }*/
    public function rules(): array
    {
        /** @var \App\Models\Checkpoint|null $checkpoint */
        $checkpoint = $this->route('checkpoint');
        $trigger = $this->input('trigger_type', $checkpoint?->trigger_type?->value);

        $sectionUnique = Rule::unique('checkpoints')
            ->where(fn ($q) => $q
                ->where('lesson_id', $checkpoint?->lesson_id ?? (int) $this->input('lesson_id'))
                ->where('trigger_type', 'section')
                ->where('section_order', $this->input('section_order'))
            );

        if ($checkpoint) {
            $sectionUnique = $sectionUnique->ignore($checkpoint->id);
        }

        return [
            'question_id'      => ['sometimes', 'nullable', 'integer', 'exists:questions,id'],
            'trigger_type'     => ['sometimes', Rule::in(['time', 'section'])],
            'timecode_seconds' => [
                'nullable', 'integer', 'min:0',
                Rule::requiredIf(fn () => $trigger === 'time'),
            ],
            'section_order'    => [
                'nullable', 'integer', 'min:1',
                Rule::requiredIf(fn () => $trigger === 'section'),
                Rule::when($trigger === 'section', $sectionUnique),
            ],
            'required'         => ['sometimes', 'boolean'],
            'hint'             => ['sometimes', 'nullable', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('required')) {
            $this->merge([
                'required' => filter_var($this->input('required'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE),
            ]);
        }
    }
}
