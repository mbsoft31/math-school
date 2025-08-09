<?php

declare(strict_types=1);

namespace Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Seeds a sample course with:
 * - 1 video lesson
 * - 1 markdown lesson with 2 sections
 */
class CourseLessonSectionSeeder extends Seeder
{
    public function run(): void
    {
        // Find or create an author to own the course.
        $authorId = (int) (DB::table('users')->value('id') ?? 0);
        if ($authorId === 0) {
            $authorId = (int) DB::table('users')->insertGetId([
                'name' => 'Author One',
                'email' => 'author@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $now = CarbonImmutable::now();

        // Create a course
        $courseId = (int) DB::table('courses')->insertGetId([
            'title' => 'Intro to Secondary Math (Arabic)',
            'description' => 'Foundational math concepts explained clearly. يشمل هذا المقرر ملخصات وشرحًا مبسطًا.',
            'author_id' => $authorId,
            'published_at' => $now->subDays(2),
            'created_at' => $now,
            'updated_at' => $now,
            'deleted_at' => null,
        ]);

        // Lesson 1: Video
        $videoLessonId = (int) DB::table('lessons')->insertGetId([
            'course_id' => $courseId,
            'title' => 'Real Numbers: Video Overview',
            'description' => 'A concise video intro to real numbers.',
            'order' => 1,
            'type' => 'video',
            'content_url' => 'https://cdn.example.com/videos/real-numbers-intro.mp4',
            'body' => null,
            'created_at' => $now,
            'updated_at' => $now,
            'deleted_at' => null,
        ]);

        // Lesson 2: Markdown
        $markdownLessonId = (int) DB::table('lessons')->insertGetId([
            'course_id' => $courseId,
            'title' => 'Real Numbers: Notes',
            'description' => 'Written notes with examples and quick checks.',
            'order' => 2,
            'type' => 'markdown',
            'content_url' => null,
            'body' => <<<MD
# Real Numbers (الأعداد الحقيقية)

- Definition and properties
- Examples and counterexamples
- Quick practice items
MD,
            'created_at' => $now,
            'updated_at' => $now,
            'deleted_at' => null,
        ]);

        // Sections for the markdown lesson
        DB::table('sections')->insert([
            [
                'lesson_id' => $markdownLessonId,
                'title' => 'Definition & Properties',
                'order' => 1,
                'body' => <<<MD
## Definition
Real numbers include rational and irrational numbers.
**Examples:** 1/2, √2, π.

## Properties
- Closure, associativity, commutativity
- Distributive property
MD,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ],
            [
                'lesson_id' => $markdownLessonId,
                'title' => 'Examples & Practice',
                'order' => 2,
                'body' => <<<MD
### Quick Practice
1. Classify: 3/7
2. Classify: √3
3. Is 0 rational?

> **ملاحظة:** الأمثلة متوافقة مع RTL.
MD,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ],
        ]);
    }
}
