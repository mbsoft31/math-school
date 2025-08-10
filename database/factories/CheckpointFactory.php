<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Checkpoint;
use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Checkpoint>
 */
class CheckpointFactory extends Factory
{
    protected $model = Checkpoint::class;

    public function definition(): array
    {
        return [
            'lesson_id'   => Lesson::factory(),
            // keep nullable by default to match your minimal schema
            'question_id' => null,
            'created_at'  => now(),
            'updated_at'  => now(),
        ];
    }

    /**
     * Attach a Question automatically.
     */
    public function withQuestion(): self
    {
        return $this->state(fn () => [
            'question_id' => Question::factory(),
        ]);
    }
}
