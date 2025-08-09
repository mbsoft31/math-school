<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validate storing a Course.
 */
class CourseStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Policy can be added in controller via authorizeResource
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string'],
            'author_id'    => ['required', 'integer', 'exists:users,id'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
