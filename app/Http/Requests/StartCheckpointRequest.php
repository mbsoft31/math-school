<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Start (or resume) a checkpoint attempt for the current user.
 * Route guards ensure parent/child correctness.
 */
class StartCheckpointRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        // No body needed; using route params. Keep here for future flags.
        return [];
    }
}
