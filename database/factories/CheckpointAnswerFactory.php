<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\CheckpointAnswer;
use App\Models\CheckpointAttempt;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CheckpointAnswer>
 */
class CheckpointAnswerFactory extends Factory
{
    protected $model = CheckpointAnswer::class;

    public function definition(): array
    {
        return [
            'attempt_id'  => CheckpointAttempt::factory(),
            'answer_text' => $this->faker->sentence(8),
            'answer_data' => null,
        ];
    }
}
