<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validate updating a Course.
 */
class CourseUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['sometimes', 'string', 'max:255'],
            'description'  => ['sometimes', 'string'],
            'author_id'    => ['sometimes', 'integer', 'exists:users,id'],
            'published_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
