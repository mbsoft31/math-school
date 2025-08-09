<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'title'        => $this->faker->sentence(4),
            'description'  => $this->faker->paragraphs(2, true),
            'author_id'    => User::factory(),
            'published_at' => $this->faker->boolean(80) ? now()->subDays($this->faker->numberBetween(0, 30)) : null,
        ];
    }

    public function published(): self
    {
        return $this->state(fn () => ['published_at' => now()]);
    }
}
