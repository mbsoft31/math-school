<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Lesson;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Section>
 */
class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory()->state(['type' => 'markdown']),
            'title'     => $this->faker->sentence(4),
            'order'     => $this->faker->numberBetween(1, 20),
            'body'      => "## " . $this->faker->sentence(3) . "\n\n" . $this->faker->paragraphs(2, true),
        ];
    }
}
