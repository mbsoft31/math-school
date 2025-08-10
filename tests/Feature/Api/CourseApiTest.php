<?php

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns all courses with minimal lesson data', function () {
    Course::factory()
        ->has(Lesson::factory()->count(2))
        ->count(3)
        ->create();

    $response = $this->getJson('/api/courses');

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'description', 'lessons']
            ]
        ]);
});

it('returns a single course with its lessons', function () {
    $course = Course::factory()
        ->has(Lesson::factory()->count(2))
        ->create();

    $response = $this->getJson("/api/courses/{$course->id}");

    dump($response->getContent());

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id', 'title', 'lessons' => [['id', 'title', 'description']]
            ]
        ]);
});
