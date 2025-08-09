<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\LessonType;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Lesson>
 */
class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        /** @var LessonType $type */
        $type = $this->faker->randomElement([LessonType::Video, LessonType::Pdf, LessonType::Markdown]);

        $contentUrl = null;
        $body = null;

        if ($type === LessonType::Video) {
            $contentUrl = 'https://cdn.example.com/videos/' . $this->faker->slug() . '.mp4';
        } elseif ($type === LessonType::Pdf) {
            $contentUrl = 'https://cdn.example.com/docs/' . $this->faker->slug() . '.pdf';
        } else {
            $body = "# " . $this->faker->sentence(3) . "\n\n" . $this->faker->paragraphs(2, true);
        }

        return [
            'course_id'   => Course::factory(),
            'title'       => $this->faker->sentence(5),
            'description' => $this->faker->optional()->paragraph(),
            'order'       => $this->faker->numberBetween(1, 50),
            'type'        => $type,
            'content_url' => $contentUrl,
            'body'        => $body,
        ];
    }

    /**
     * Convenience to force a specific type.
     */
    public function type(LessonType $type): self
    {
        return $this->state(function () use ($type) {
            return ['type' => $type];
        });
    }

    /**
     * Ensures the invariant (video/pdf => content_url; markdown => body).
     */
    public function configure(): static
    {
        return $this->afterMaking(function (Lesson $lesson): void {
            if ($lesson->type === LessonType::Markdown) {
                $lesson->content_url = null;
                $lesson->body = $lesson->body ?? "# Notes\n\nContent...";
            } else {
                $lesson->body = null;
                $lesson->content_url = $lesson->content_url ?? 'https://cdn.example.com/fallback.' . ($lesson->type === LessonType::Video ? 'mp4' : 'pdf');
            }
        })->afterCreating(function (Lesson $lesson): void {
            // no-op
        });
    }
}
