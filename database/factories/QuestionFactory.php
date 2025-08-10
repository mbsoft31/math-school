<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition(): array
    {
        return [
            'title'       => $this->faker->sentence(6),
            'body'        => $this->faker->paragraphs(2, true),
            // Add/rename fields here once your Question schema is finalized.
            // e.g. 'type' => 'mcq', 'choices' => json_encode([...]), etc.
            'created_at'  => now(),
            'updated_at'  => now(),
        ];
    }
}
