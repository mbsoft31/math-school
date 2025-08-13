<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\CheckpointAttempt;
use Illuminate\Foundation\Http\FormRequest;

class SubmitCheckpointRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CheckpointAttempt $attempt */
        $attempt = $this->route('attempt');

        return auth()->check() && $attempt && $attempt->user_id === auth()->id();
    }

    public function rules(): array
    {
        return [];
    }
}
